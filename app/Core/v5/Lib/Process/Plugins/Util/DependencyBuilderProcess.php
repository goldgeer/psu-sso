<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\SmartProcessPipeline;

class DependencyBuilderProcess
{
    protected SmartProcessPipeline $pipe;
    protected $input;
    protected $client;
    public function __construct($input, array $pipe, callable $client)
    {
        $this->pipe = new SmartProcessPipeline($pipe);
        $this->input = $input;
        $this->client = $client;
    }

    public function process($context)
    {
        return ($this->client)($this->pipe->process($this->input))->process($context);
    }
}
