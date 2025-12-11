<?php

namespace App\Repositories\Abstract;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

abstract class AbstractRepository
{
    protected Builder $query;
    protected string $model;

    abstract public function getModel(): string;


    public function __construct()
    {
        $this->model = $this->getModel();
        $this->query = $this->model::query();
    }

    public function all(array $columns = ['*']): Collection
    {
        return $this->query->get($columns);
    }

    public function with(string|array $with = []): AbstractRepository
    {
        $this->query->with($with);
        return $this;
    }

    public function findOrFail($id, $columns = ['*']): Model|Collection|null
    {
        return $this->query->findOrFail($id, $columns);
    }

    public function create(Data $dto): Model
    {
        return $this->query->create($dto->toArray());
    }
}
