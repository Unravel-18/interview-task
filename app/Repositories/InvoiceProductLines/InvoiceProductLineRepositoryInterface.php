<?php

namespace App\Repositories\InvoiceProductLines;

use App\Models\InvoiceProductLine;
use App\Repositories\Abstract\AbstractRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

interface InvoiceProductLineRepositoryInterface
{
    public function all(array $columns = ['*']): Collection;
    public function with(string|array $with = []): AbstractRepository;
    public function findOrFail($id, $columns = ['*']): Model|Collection|null;
    public function create(Data $dto): Model|InvoiceProductLine;
}
