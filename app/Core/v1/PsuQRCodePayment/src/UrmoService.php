<?php

namespace App\Core\v1\PsuQRCodePayment\src;

class UrmoService
{
    protected URMOClient $client;

    public function __construct()
    {
        $this->client = $this->createClient();
    }

    protected function createClient(): URMOClient
    {
        return new URMOClient(env('URMO_HOST'));
    }
}
