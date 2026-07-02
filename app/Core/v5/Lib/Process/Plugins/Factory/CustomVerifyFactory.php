<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use Exception;

class CustomVerifyFactory
{

    protected $objective;
    protected $in;
    protected Exception $exception;

    public function __construct(callable $objective, array $in, Exception $exception)
    {
        $this->objective = $objective;
        $this->in = $in;
        $this->exception = $exception;
    }
    public function process($context)
    {
        $objective = ($this->objective)($context);
        throw_unless(in_array($objective, $this->in), $this->exception);
        return $context;
    }
}
