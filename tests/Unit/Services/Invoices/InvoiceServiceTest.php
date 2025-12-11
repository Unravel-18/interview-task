<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Invoices;

use App\DTO\Api\InvoiceProductLine\InvoiceProductLineCreateDTO;
use App\DTO\Api\Invoices\InvoiceCreateDTO;
use App\DTO\Notification\NotifyData;
use App\Enums\Invoices\InvoiceStatusEnum;
use App\Facades\Notifications\Notification;
use App\Models\Invoice;
use App\Models\InvoiceProductLine;
use App\Repositories\Abstract\AbstractRepository;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Services\Invoices\InvoiceProductLineService;
use App\Services\Invoices\InvoiceService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Mockery;
use PHPUnit\Framework\Attributes\CoversClass;
use Ramsey\Uuid\Uuid;
use Tests\TestCase;

#[CoversClass(InvoiceService::class)]
class InvoiceServiceTest extends TestCase
{
    private InvoiceRepositoryInterface $repo;
    private InvoiceProductLineService $productLineService;
    private InvoiceService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repo = Mockery::mock(InvoiceRepositoryInterface::class);
        $this->productLineService = Mockery::mock(InvoiceProductLineService::class);
        $this->service = new InvoiceService($this->repo, $this->productLineService);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testIndexReturnsInvoices(): void
    {
        $expected = new EloquentCollection([new Invoice()]);

        $chain = Mockery::mock(AbstractRepository::class);

        $this->repo->shouldReceive('with')->once()->with('productLines')->andReturn($chain);

        $chain->shouldReceive('all')->once()->andReturn($expected);

        $result = $this->service->index();

        $this->assertInstanceOf(EloquentCollection::class, $result);
        $this->assertCount(1, $result);
    }

    public function testShowReturnsInvoiceWithProductLines(): void
    {
        $id = Uuid::uuid4();
        $invoice = new Invoice();

        $chain = Mockery::mock(AbstractRepository::class);

        $this->repo->shouldReceive('with')->once()->with('productLines')->andReturn($chain);

        $chain->shouldReceive('findOrFail')->once()->with($id->toString())->andReturn($invoice);

        $result = $this->service->show($id);

        $this->assertInstanceOf(Model::class, $result);
        $this->assertSame($invoice, $result);
    }

    public function testStoreCreatesDraftInvoiceWithoutLinesAndReturnsIt(): void
    {
        $dto = InvoiceCreateDTO::from([
            'status' => InvoiceStatusEnum::Draft,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'product_lines' => [],
        ]);

        $invoice = new Invoice();
        $invoice->id = (string) Uuid::uuid4();
        $invoice->status = InvoiceStatusEnum::Draft;

        $this->repo->shouldReceive('create')->once()->with($dto)->andReturn($invoice);

        $this->repo->shouldReceive('updateTotalPrice')->never();

        $invoice->setRelation('productLines', new EloquentCollection());

        $result = $this->service->store($dto);

        $this->assertSame($invoice, $result);
        $this->assertEquals(InvoiceStatusEnum::Draft, $result->status);
        $this->assertSame(0.0, (float) ($result->total_price ?? 0));
        $this->assertTrue($result->relationLoaded('productLines'));
        $this->assertCount(0, $result->productLines);
    }

    public function testStoreCreatesInvoiceWithLinesAndAggregatesTotal(): void
    {
        $dto = InvoiceCreateDTO::from([
            'status' => InvoiceStatusEnum::Draft,
            'customer_name' => 'Alice',
            'customer_email' => 'alice@example.com',
            'product_lines' => [
                ['name' => 'A', 'quantity' => 2, 'unit_price' => 100],
                ['name' => 'B', 'quantity' => 3, 'unit_price' => 50],
            ],
        ]);

        $invoice = new Invoice();
        $invoice->id = (string) Uuid::uuid4();
        $invoice->status = InvoiceStatusEnum::Draft;

        $this->repo->shouldReceive('create')->once()->with($dto)->andReturn($invoice);

        $line1 = new InvoiceProductLine(['total_unit_price' => 200.0]);
        $line2 = new InvoiceProductLine(['total_unit_price' => 150.0]);

        $this->productLineService
            ->shouldReceive('store')->once()->with(Mockery::on(function (InvoiceProductLineCreateDTO $l) use ($invoice) {
                return $l->name === 'A' && $l->quantity === 2 && $l->unit_price === 100.0 && $l->invoice_id === $invoice->id;
            }))->andReturn($line1);
        $this->productLineService
            ->shouldReceive('store')->once()->with(Mockery::on(function (InvoiceProductLineCreateDTO $l) use ($invoice) {
                return $l->name === 'B' && $l->quantity === 3 && $l->unit_price === 50.0 && $l->invoice_id === $invoice->id;
            }))->andReturn($line2);

        $updated = new Invoice();
        $updated->id = $invoice->id;
        $updated->status = InvoiceStatusEnum::Draft;
        $updated->total_price = 350.0;
        $updated->setRelation('productLines', new EloquentCollection());

        $this->repo
            ->shouldReceive('updateTotalPrice')->once()->with($invoice->id, 350.0)->andReturn($updated);

        $result = $this->service->store($dto);

        $this->assertSame(350.0, (float) $result->total_price);
        $this->assertEquals(InvoiceStatusEnum::Draft, $result->status);
    }

    public function testSendNotifiesAndMovesToSendingWhenSuccess(): void
    {
        $data = NotifyData::from([
            'to_email' => 'client@example.com',
            'subject' => 'Invoice',
            'message' => 'Please pay',
            'resource_id' => (string) Uuid::uuid4(),
        ]);

        Notification::shouldReceive('notify')->once()->with($data)->andReturn(true);

        $updated = new Invoice();
        $updated->id = $data->resource_id;
        $updated->status = InvoiceStatusEnum::Sending;

        $this->repo
            ->shouldReceive('changeStatus')
            ->once()
            ->with(
                Mockery::type('string'),
                Mockery::on(fn($s) => ($s instanceof InvoiceStatusEnum) && $s->value === InvoiceStatusEnum::Sending->value)
            )
            ->andReturn($updated);

        $result = $this->service->send($data);

        $this->assertTrue($result);
    }

    public function testSendReturnsFalseWhenNotificationFails(): void
    {
        $data = NotifyData::from([
            'to_email' => 'client@example.com',
            'subject' => 'Invoice',
            'message' => 'Please pay',
            'resource_id' => (string) Uuid::uuid4(),
        ]);

        Notification::shouldReceive('notify')->once()->with($data)->andReturn(false);

        $this->repo->shouldReceive('changeStatus')->never();

        $result = $this->service->send($data);

        $this->assertFalse($result);
    }

    public function testMarkAsSentReturnsFalseIfStatusIsNotSending(): void
    {
        $id = Uuid::uuid4();

        $invoice = new Invoice();
        $invoice->id = $id->toString();
        $invoice->status = InvoiceStatusEnum::Draft;

        $this->repo->shouldReceive('findOrFail')->once()->with($id->toString())->andReturn($invoice);

        Log::spy();
        $this->repo->shouldReceive('changeStatus')->never();

        $result = $this->service->markAsSent($id);

        $this->assertFalse($result);
    }

    public function testMarkAsSentChangesStatusWhenCurrentlySending(): void
    {
        $id = Uuid::uuid4();

        $invoice = new Invoice();
        $invoice->id = $id->toString();
        $invoice->status = InvoiceStatusEnum::Sending;

        $this->repo->shouldReceive('findOrFail')->once()->with($id->toString())->andReturn($invoice);

        $this->repo
            ->shouldReceive('changeStatus')
            ->once()
            ->with($id->toString(), InvoiceStatusEnum::SentToClient)
            ->andReturn($invoice);

        $result = $this->service->markAsSent($id);

        $this->assertTrue($result);
    }
}
