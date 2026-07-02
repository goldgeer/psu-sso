<?php

namespace App\Core\v5\Util\Usecase;

use App\Core\v5\Lib\Process\ProcessPipeline;

abstract class BaseUsecase
{
    abstract protected function factories(): array;

    public function process($data)
    {
        return ProcessPipeline::of($this->factories())->process($data);
    }
}
