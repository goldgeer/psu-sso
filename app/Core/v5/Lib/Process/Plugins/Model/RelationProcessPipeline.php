<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Lib\Process\SmartProcessPipeline;

class RelationProcessPipeline
{
    protected string $relation;
    protected SmartProcessPipeline $process;
    public function __construct(string $relation, array $processes)
    {
        $this->relation = $relation;
        $this->process = new SmartProcessPipeline($processes);
    }

    public function process($context)
    {
        return $context->whereHas($this->relation, function ($builder) {
            $this->process->process($builder);
        });
    }
}
