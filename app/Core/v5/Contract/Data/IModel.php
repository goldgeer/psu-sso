<?php

namespace App\Core\v5\Contract\Data;

use Illuminate\Database\Eloquent\Model;

interface IModel
{
    public function model(): Model;
}
