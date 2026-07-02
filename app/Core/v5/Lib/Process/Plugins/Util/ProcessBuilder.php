<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class ProcessBuilder
{
    protected $processable;
    public function __construct(callable $processable)
    {
        $this->processable = $processable;
    }
    public function process($context)
    {
        $process = ($this->processable)($context);
        return $process->process($context);
    }
}
