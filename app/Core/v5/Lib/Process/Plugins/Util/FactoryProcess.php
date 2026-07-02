<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\ProcessPipeline;

class FactoryProcess
{
    protected $pipeable;
    protected $inputable;

    public function __construct(callable $inputable, callable $pipeable)
    {
        $this->inputable = $inputable;
        $this->pipeable = $pipeable;
    }

    public function process($data)
    {
        $input = ($this->inputable)($data);
        return ProcessPipeline::of(($this->pipeable)($data))
            ->process($input);
    }
}
