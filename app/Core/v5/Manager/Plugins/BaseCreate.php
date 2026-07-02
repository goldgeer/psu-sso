<?php

namespace App\Core\v5\Manager\Plugins;

use Illuminate\Database\Eloquent\Model;

trait BaseCreate
{
    public function create(array $attributes): Model
    {
        return $this->relation->create($attributes);
    }
}
