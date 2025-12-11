<?php

declare(strict_types=1);

namespace Tests\Unit\Listeners\Invoices;

use App\Events\Invoices\ResourceDeliveredEvent;
use App\Listeners\Invoices\ResourceDeliveredListener;
use App\Services\Invoices\InvoiceService;
use Mockery;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

#[CoversClass(ResourceDeliveredListener::class)]
class ResourceDeliveredListenerTest extends TestCase
{
    public function testHandleCallsServiceMarkAsSent(): void
    {
        $service = Mockery::mock(InvoiceService::class);
        $listener = new ResourceDeliveredListener($service);

        $uuid = Uuid::uuid4();
        $event = new ResourceDeliveredEvent($uuid);

        $service->shouldReceive('markAsSent')->once()->with($uuid)->andReturnTrue();

        $listener->handle($event);

        $this->assertTrue(true);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
