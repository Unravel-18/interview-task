<?php

namespace App\Repositories\InvoiceProductLines;

use App\DTO\Api\InvoiceProductLine\InvoiceProductLineCreateDTO;
use App\Models\InvoiceProductLine;
use App\Repositories\Abstract\AbstractRepository;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

class InvoiceProductLineRepository extends AbstractRepository implements InvoiceProductLineRepositoryInterface
{

    public function getModel(): string
    {
        return InvoiceProductLine::class;
    }

    public function create(InvoiceProductLineCreateDTO|Data $dto): Model|InvoiceProductLine
    {
        $modelClass = $this->getModel();
        $productLine = new $modelClass($dto->except('invoice_id')->toArray());
        $productLine->invoice_id = $dto->invoice_id;
        $productLine->save();

        return $productLine;
    }

}
