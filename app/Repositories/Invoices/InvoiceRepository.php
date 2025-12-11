<?php

namespace App\Repositories\Invoices;

use App\DTO\Api\InvoiceProductLine\InvoiceProductLineCreateDTO;
use App\DTO\Api\Invoices\InvoiceCreateDTO;
use App\Enums\Invoices\InvoiceStatusEnum;
use App\Models\Invoice;
use App\Repositories\Abstract\AbstractRepository;
use App\Repositories\InvoiceProductLines\InvoiceProductLineRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

class InvoiceRepository extends AbstractRepository implements InvoiceRepositoryInterface
{
    protected InvoiceProductLineRepositoryInterface $productLineRepository;
    public function __construct(InvoiceProductLineRepositoryInterface $productLineRepository)
    {
        parent::__construct();
        $this->productLineRepository = $productLineRepository;
    }


    public function getModel(): string
    {
        return Invoice::class;
    }

    public function create(InvoiceCreateDTO|Data $dto): Model|Invoice
    {
        $invoice = $this->model::create($dto->except('product_lines','total_price')->toArray());

        return $invoice->refresh();
    }

    public function updateTotalPrice(string $invoiceId, float $totalPrice): Invoice
    {
        $invoice = $this->query->findOrFail($invoiceId);
        $invoice->total_price = $totalPrice;
        $invoice->save();
        return $invoice;
    }

    public function changeStatus(string $invoiceId, InvoiceStatusEnum $status): Invoice
    {
        $invoice = $this->query->findOrFail($invoiceId);
        $invoice->status = $status;
        $invoice->save();

        return $invoice;
    }

}
