<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\ProcessPipeline;

class ChildProcess
{
    protected array $pipeable;
    protected $inputable;

    public function __construct(callable $inputable, array $pipeable)
    {
        $this->inputable = $inputable;
        $this->pipeable = $pipeable;
    }

    public function process($data)
    {
        ProcessPipeline::of($this->pipeable)
            ->process(($this->inputable)($data));
        return $data;
    }
}
