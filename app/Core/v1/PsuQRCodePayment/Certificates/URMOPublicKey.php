<?php

namespace App\Core\v1\PsuQRCodePayment\Certificates;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;

class URMOPublicKey implements ICertificate
{
    public function content()
    {
        return openssl_pkey_get_public(file_get_contents(env("URMO_CERTIFICATE")));
    }
}
