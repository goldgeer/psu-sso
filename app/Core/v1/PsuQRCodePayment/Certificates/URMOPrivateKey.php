<?php

namespace App\Core\v1\PsuQRCodePayment\Certificates;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;

class URMOPrivateKey implements ICertificate
{
    public function content()
    {
        return openssl_pkey_get_private(file_get_contents(env("URMO_PRIVATE")),env("URMO_PRIVATE_PASSPHRASE"));
    }
}
