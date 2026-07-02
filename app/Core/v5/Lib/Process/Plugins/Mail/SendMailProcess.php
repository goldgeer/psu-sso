<?php

namespace App\Core\v5\Lib\Process\Plugins\Mail;

use Illuminate\Support\Facades\Mail;

class SendMailProcess
{
    protected $addressable;
    protected $mailable;
    public function __construct(
        callable $addressable,
        callable $mailable
    ) {
        $this->addressable = $addressable;
        $this->mailable = $mailable;
    }

    public function __invoke($context)
    {
        return $this->process($context);
    }

    public function process($context)
    {
        $address = ($this->addressable)($context);
        $mail = ($this->mailable)($context);
        Mail::to($address)->queue($mail);
        return $context;
    }
}
