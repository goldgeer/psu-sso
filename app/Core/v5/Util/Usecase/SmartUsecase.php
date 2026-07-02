<?php

namespace App\Core\v5\Util\Usecase;

use App\Core\v5\Lib\Process\ProcessPipeline;
use App\Core\v5\Lib\Process\SmartProcessPipeline;

abstract class SmartUsecase
{
    abstract protected function factories(): array;

    public function process($data)
    {
        return SmartProcessPipeline::of($this->factories())->process($data);
    }
}
