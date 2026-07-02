<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Contract\Data\IStatus;
use Exception;

class StatusVerifyProcess
{
    protected $status;
    public function __construct($status)
    {
        $this->status = $status;
    }

    public function process(IStatus $context)
    {
        throw_unless($context->status() == $this->status, new Exception("Invalis Status"));
        return $context;
    }
}
