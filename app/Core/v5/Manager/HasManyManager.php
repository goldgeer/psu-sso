<?php

namespace App\Core\v5\Manager;

use App\Core\v5\Contract\Features\IdentifyFeature;
use App\Core\v5\Contract\Features\IGetCollectionFeature;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasManyManager implements IdentifyFeature, IGetCollectionFeature
{
    protected HasMany $relation;
    public function __construct(HasMany $relation)
    {
        $this->relation = $relation;
    }

    public function get(): Collection
    {
        return $this->relation->get();
    }
    public function id($id): Model
    {
        return $this->relation->findOrFail($id);
    }

    public function list(array $list, string $key = 'id'): Collection
    {
        return $this->relation->whereIn($key, $list)->get();
    }
}
