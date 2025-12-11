<?php

namespace App\Services\Invoices;

use App\DTO\Api\InvoiceProductLine\InvoiceProductLineCreateDTO;
use App\DTO\Api\Invoices\InvoiceCreateDTO;
use App\DTO\Notification\NotifyData;
use App\Enums\Invoices\InvoiceStatusEnum;
use App\Facades\Notifications\Notification;
use App\Models\Invoice;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\UuidInterface;

class InvoiceService
{
    protected InvoiceRepositoryInterface $repository;
    protected InvoiceProductLineService $productLineService;

    public function __construct(
        InvoiceRepositoryInterface $repository,
        InvoiceProductLineService $productLineService
    )
    {
        $this->repository = $repository;
        $this->productLineService = $productLineService;
    }

    public function index(): Collection
    {
        return $this->repository->with('productLines')->all();
    }

    public function show(UuidInterface $id): Invoice|Model
    {
        return $this->repository->with('productLines')->findOrFail($id->toString());
    }

    public function store(InvoiceCreateDTO $dto): Invoice
    {
        $invoice = $this->repository->create($dto);

        if ($dto->product_lines){
            $invoiceTotalPrice = 0;
            foreach ($dto->product_lines as $productLine) {
                $productLineDTO = InvoiceProductLineCreateDTO::from($productLine);
                $productLineDTO->invoice_id = $invoice->id;
                $productLine = $this->productLineService->store($productLineDTO);
                $invoiceTotalPrice += $productLine->total_unit_price;
            }
            $invoice = $this->repository->updateTotalPrice($invoice->id, $invoiceTotalPrice);
        }

        return $invoice->loadMissing('productLines');
    }

    public function send(NotifyData $data): bool
    {
        $result = Notification::notify($data);

        if ($result){
            $this->repository->changeStatus($data->resource_id,InvoiceStatusEnum::Sending);
            return true;
        }
        return false;
    }

    public function markAsSent(UuidInterface $id): bool
    {
        $invoice = $this->repository->findOrFail($id->toString());
        if ($invoice->status !== InvoiceStatusEnum::Sending) {
            Log::error('Invoice status is not sending');
            return false;
        }
        $this->repository->changeStatus($id,InvoiceStatusEnum::SentToClient);
        return true;
    }
}
