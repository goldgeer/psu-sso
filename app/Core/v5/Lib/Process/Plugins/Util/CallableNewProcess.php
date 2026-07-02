<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class CallableNewProcess
{
    protected $callable;
    public function __construct(callable $callable)
    {
        $this->callable = $callable;
    }

    public function process($context)
    {
        ($this->callable)($context);
        return $context;
    }
}
