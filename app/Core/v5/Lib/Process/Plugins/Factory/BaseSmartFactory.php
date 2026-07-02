<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use App\Core\v5\Lib\Process\Plugins\Util\SmartFactoryProcess;

abstract class BaseSmartFactory
{

    abstract protected function factories(): SmartFactoryProcess;

    public function process($context)
    {
        return $this->factories()->process($context);
    }
}
