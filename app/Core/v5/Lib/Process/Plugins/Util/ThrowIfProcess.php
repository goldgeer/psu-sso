<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use Exception;

class ThrowIfProcess
{

    protected $condition;
    protected Exception $exception;
    public function __construct(callable $condition, Exception $exception)
    {
        $this->condition = $condition;
        $this->exception = $exception ?? new Exception('Throw unless process');
    }

    public function process($context)
    {
        throw_if(($this->condition)($context), $this->exception);
        return $context;
    }
}
