<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use App\Core\v5\Contract\Data\IStatus;
use Exception;

class VerifyStatusFactory
{
    protected array $status;
    protected Exception $exception;
    public function __construct(array $status, Exception $exception)
    {
        $this->status = $status;
        $this->exception = $exception;
    }
    public function process(IStatus $context)
    {
        throw_unless(in_array($context->status(), $this->status), $this->exception);
        return $context;
    }
}
