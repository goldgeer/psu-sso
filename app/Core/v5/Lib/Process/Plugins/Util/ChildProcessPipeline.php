<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\ProcessPipeline;

class ChildProcessPipeline
{
    protected $pipeable;

    public function __construct(callable $pipeable)
    {
        $this->pipeable = $pipeable;
    }

    public function process($data)
    {
        ProcessPipeline::of(($this->pipeable)($data))
            ->process($data);
        return $data;
    }
}
