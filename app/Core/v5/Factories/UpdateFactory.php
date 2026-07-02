<?php

namespace App\Core\v5\Factories;

use App\Core\v5\Lib\Process\Plugins\Model\UpdateModelProcess;
use Illuminate\Database\Eloquent\Model;

class UpdateFactory
{
    protected $modelResolver;
    protected $dataResolver;
    public function __construct(callable $modelResolver, callable $dataResolver)
    {
        $this->modelResolver = $modelResolver;
        $this->dataResolver = $dataResolver;
    }
    public function process($context): Model
    {
        $model = ($this->modelResolver)($context);
        $data = ($this->dataResolver)($context);
        return (new UpdateModelProcess($data))->process($model);
    }
}
