<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use Exception;

class ThrowUnlessProcess
{

    protected $condition;
    protected Exception $exception;
    public function __construct(callable $condition, ?Exception $exception = null)
    {
        $this->condition = $condition;
        $this->exception = $exception ?? new Exception('Throw unless process');
    }

    public function process($context)
    {
        throw_unless(($this->condition)($context), $this->exception);
        return $context;
    }
}
