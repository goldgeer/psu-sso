<?php

namespace App\Core\v1\PsuQRCodePayment\Contracts;

use App\Core\v1\PsuQRCodePayment\src\URMOClient;

interface IClient
{
    public function create(): URMOClient;
}
