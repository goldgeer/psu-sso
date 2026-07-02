<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Model;

class SaveModelProcess
{
    public function process(Model $model): Model
    {
        $model->save();
        return $model;
    }
}
