<?php

namespace App\Core\v1\PsuQRCodePayment\Certificates;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use App\Core\v1\PsuQRCodePayment\Models\SecurityHeader;
use App\Core\v1\PsuQRCodePayment\Models\StringCertificate;
use App\Core\v1\PsuQRCodePayment\Requests\GetRequest;
use App\Core\v1\PsuQRCodePayment\src\URMOClient;
use Exception;

class URMOApiPublicKey implements ICertificate
{
    protected URMOClient $client;
    public function __construct()
    {
        $this->client = new URMOClient(env("URMO_HOST"));
    }

    public function content()
    {
        $apiCertificate = $this->client->send(new GetRequest('/mas/v2/_jwtapi/x5c', new SecurityHeader));
        $cert = new StringCertificate((string) $apiCertificate);
        $resuorce = openssl_pkey_get_public($cert->content());
        throw_unless($resuorce,new Exception("Api Public key fails"));
        return $resuorce;
    }
}
