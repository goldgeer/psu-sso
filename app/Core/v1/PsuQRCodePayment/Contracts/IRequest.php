<?php

namespace App\Core\v1\PsuQRCodePayment\Contracts;

use GuzzleHttp\Client;

interface IRequest
{
    public function send(Client $client);
}
