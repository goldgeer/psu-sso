<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Contract\Features\INewFeature;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelAssociateProcess
{
    protected Model $model;
    public function __construct(Model $model)
    {
        $this->model = $model;
    }
    public function process(BelongsTo $relation): Model
    {
        return  $relation->associate($this->model);
    }
}
