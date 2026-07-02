<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\SmartProcessPipeline;

class SwitchProcess
{
    protected $switch;
    protected SmartProcessPipeline $process;
    public function __construct($switch,array $process)
    {
        $this->switch = $switch;
        $this->process = new SmartProcessPipeline($process);
    }

    public function process($context)
    {
        if ($this->switch) {
            return $this->process->process($context);
        } else {
            return $context;
        }

    }
}
