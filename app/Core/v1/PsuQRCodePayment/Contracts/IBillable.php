<?php

namespace App\Core\v1\PsuQRCodePayment\Contracts;

interface IBillable
{
    public function createBill(): IBilling;
}
