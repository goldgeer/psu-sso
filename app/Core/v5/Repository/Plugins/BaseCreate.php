<?php

namespace App\Core\v5\Repository\Plugins;

use Illuminate\Database\Eloquent\Model;

trait BaseCreate
{
    public function create(array $attributes): Model
    {
        return $this->builder()->create($attributes);
    }
}
