<?php

namespace App\Services\Invoices;

use App\DTO\Api\InvoiceProductLine\InvoiceProductLineCreateDTO;
use App\Models\InvoiceProductLine;
use App\Repositories\InvoiceProductLines\InvoiceProductLineRepositoryInterface;
use Illuminate\Http\JsonResponse;

class InvoiceProductLineService
{
    protected InvoiceProductLineRepositoryInterface $repository;

    public function __construct(InvoiceProductLineRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(InvoiceProductLineCreateDTO $dto): InvoiceProductLine
    {
        return $this->repository->create($dto);
    }

}
