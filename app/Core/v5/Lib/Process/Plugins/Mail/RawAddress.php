<?php

namespace App\Core\v5\Lib\Process\Plugins\Mail;

use App\Core\v5\Contract\Data\IMailAddress;

class RawAddress implements IMailAddress
{
    protected $address;
    public function __construct($address)
    {
        $this->address = $address;
    }
    public function address()
    {
       return $this->address;
    }
}
