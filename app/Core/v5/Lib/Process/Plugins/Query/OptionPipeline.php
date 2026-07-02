<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

use App\Core\v5\Lib\Process\ProcessPipeline;

class OptionPipeline
{
    protected ProcessPipeline $pipeline;
    public function __construct(array $process)
    {
        $this->pipeline = new ProcessPipeline($process);
    }

    public function process($context)
    {
        return $context->where(fn($builder) => $this->pipeline->process($builder));
    }
}
