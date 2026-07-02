<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class MapArrayProcess
{
    protected $itemable;
    protected $callable;
    public function __construct(callable $itemable, callable $callable)
    {
        $this->itemable = $itemable;
        $this->callable = $callable;
    }
    public function process($context)
    {
        array_map($this->callable,($this->itemable)($context));
        return $context;
    }
}
