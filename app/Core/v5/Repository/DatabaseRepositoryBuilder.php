<?php

namespace App\Core\v5\Repository;

use App\Core\v5\Contract\Features\IdentifyFeature;
use App\Core\v5\Contract\Features\IGetCollectionFeature;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class DatabaseRepositoryBuilder implements IGetCollectionFeature, IdentifyFeature
{
    protected Builder $builder;
    public function __construct(?callable $builder = null)
    {
        $this->builder = $builder == null ? $this->builder() : $builder($this->builder());
    }
    abstract public function builder(): Builder;

    public function id($id): Model
    {
        return $this->builder->findOrFail($id);
    }

    public function get(): Collection
    {
        return $this->builder->get();
    }

    public function list(array $list, string $key = 'id'): Collection
    {
        return $this->builder->whereIn($key, $list)->get();
    }
}
