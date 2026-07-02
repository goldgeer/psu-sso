<?php

namespace App\Core\v5\Factories;

use App\Core\v5\Lib\Process\Plugins\Model\DeleteModelProcess;
use App\Core\v5\Lib\Process\ProcessPipeline;
use Illuminate\Database\Eloquent\Model;

class DeteteFactory
{
    protected $modelResolver;
    protected ProcessPipeline $process;
    public function __construct(callable $modelResolver, array $process = [])
    {
        $this->modelResolver = $modelResolver;
        $this->process = new ProcessPipeline([ ...$process, new DeleteModelProcess]);
    }
    public function process($context): Model
    {
        $model = ($this->modelResolver)($context);
        return $this->process->process($model);
    }
}
