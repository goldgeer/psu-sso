<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\ProcessPipeline;

class ChildFactoryProcess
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
        ProcessPipeline::of(($this->pipeable)($data))
            ->process(($this->inputable)($data));
        return $data;
    }

}
