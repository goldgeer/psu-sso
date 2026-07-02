<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class CallableSwitchProcess
{
    protected $switch;
    protected $process;
    public function __construct(callable $switch, $process)
    {
        $this->switch = $switch;
        $this->process = $process;
    }

    public function process($context)
    {
        if (($this->switch)($context)) {
            return $this->process->process($context);
        } else {
            return $context;
        }

    }
}
