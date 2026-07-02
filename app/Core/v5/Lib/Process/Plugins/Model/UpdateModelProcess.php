<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Model;

class UpdateModelProcess
{
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    public function process(Model $model): Model
    {
        $model->fill($this->data)->save();
        return $model;
    }
}
