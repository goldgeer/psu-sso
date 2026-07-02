<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class CallableProcess
{
    protected $callable;
    public function __construct(callable $callable)
    {
        $this->callable = $callable;
    }

    public function process($context)
    {
        return ($this->callable)($context);
    }
}
