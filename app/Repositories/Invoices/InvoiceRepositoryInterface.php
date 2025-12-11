<?php

namespace App\Repositories\Invoices;

use App\Enums\Invoices\InvoiceStatusEnum;
use App\Models\Invoice;
use App\Repositories\Abstract\AbstractRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

interface InvoiceRepositoryInterface
{
    public function all(array $columns = ['*']): Collection;
    public function with(string|array $with = []): AbstractRepository;
    public function findOrFail($id, $columns = ['*']): Model|Collection|null;
    public function create(Data $dto): Model|Invoice;
    public function updateTotalPrice(string $invoiceId, float $totalPrice): Invoice;
    public function changeStatus(string $invoiceId, InvoiceStatusEnum $status): Invoice;
}
