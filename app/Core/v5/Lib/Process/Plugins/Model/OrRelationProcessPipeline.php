<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Lib\Process\ProcessPipeline;

class OrRelationProcessPipeline
{
    protected string $relation;
    protected ProcessPipeline $process;
    public function __construct(string $relation, array $processes)
    {
        $this->relation = $relation;
        $this->process = new ProcessPipeline($processes);
    }

    public function process($context)
    {
        return $context->orWhereHas($this->relation, function ($builder) {
            $this->process->process($builder);
        });
    }
}
