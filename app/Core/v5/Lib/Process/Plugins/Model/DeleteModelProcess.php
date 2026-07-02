<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Model;

class DeleteModelProcess
{
    public function process(Model $model): Model
    {
        $model->delete();
        return $model;
    }
}
