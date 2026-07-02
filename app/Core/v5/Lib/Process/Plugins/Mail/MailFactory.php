<?php

namespace App\Core\v5\Lib\Process\Plugins\Mail;

use App\Core\v5\Contract\Data\IMailAddress;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

class MailFactory
{
    protected IMailAddress $address;
    protected Mailable $mailable;
    public function __construct(IMailAddress $address, Mailable $mailable)
    {
        $this->address = $address;
        $this->mailable = $mailable;
    }

    public function process($context)
    {
        Mail::to($this->address->address())->queue($this->mailable);
        return $context;
    }
}
