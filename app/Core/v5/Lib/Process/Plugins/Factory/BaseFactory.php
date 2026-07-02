<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use App\Core\v5\Lib\Process\Plugins\Util\FactoryProcess;

abstract class BaseFactory
{
    abstract protected function factories(): FactoryProcess;

    public function process($context)
    {
        return $this->factories()->process($context);
    }
}
