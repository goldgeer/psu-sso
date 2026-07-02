<?php

namespace App\Core\v1\PsuQRCodePayment\src;

use App\Core\v1\PsuQRCodePayment\Contracts\IRequest;
use App\Core\v1\PsuQRCodePayment\Models\Certificate;
use GuzzleHttp\Client;

class URMOClient
{
    protected Client $client;
    public function __construct(string $host)
    {
        $this->client = new Client([
            'base_uri' => $host,
            'cert' => $this->publicKey()->path(),
            'ssl_key' =>[ $this->privateKey()->path(),env("URMO_SSL_PRIVATE_PASSPHRASE")],
        ]);
    }

    protected function publicKey(): Certificate
    {
        return new Certificate(env("URMO_SSL_CERTIFICATE"));
    }

    protected function privateKey(): Certificate
    {
        return new Certificate(env("URMO_SSL_PRIVATE"));
    }

    public function send(IRequest $request)
    {
        $response = $request->send($this->client);
        return $response->getBody();
    }
}
