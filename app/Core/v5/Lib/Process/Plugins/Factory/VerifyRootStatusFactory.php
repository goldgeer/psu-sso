<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use App\Core\v5\Contract\Data\IRootStatus;
use App\Core\v5\Contract\Data\IStatus;
use Exception;

class VerifyRootStatusFactory
{
    protected array $status;
    protected Exception $exception;
    public function __construct(array $status, Exception $exception)
    {
        $this->status = $status;
        $this->exception = $exception;
    }
    public function process(IRootStatus $context)
    {
        throw_unless(in_array($context->rootStatus(), $this->status), $this->exception);
        return $context;
    }
}
