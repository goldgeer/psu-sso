<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Util\DTO\SmartProvider;

class ContextProviderProcess
{
    protected $transformers;
    public function __construct(array $transformers)
    {
        $this->transformers = $transformers;
    }
    public function process(array $data)
    {
        return new SmartProvider($data, $this->transformers);
    }
}
