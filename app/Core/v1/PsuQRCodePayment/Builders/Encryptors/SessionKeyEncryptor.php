<?php

namespace App\Core\v1\PsuQRCodePayment\Builders\Encryptors;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;

class SessionKeyEncryptor
{
    protected ICertificate $urmoPublicKey;
    public function __construct(ICertificate $urmoPublicKey)
    {
        $this->urmoPublicKey = $urmoPublicKey;
    }

    public function encrypt($sessionKey)
    {
        $endcrypt = '';
        openssl_public_encrypt(
            base64_encode($sessionKey),
            $endcrypt,
            $this->urmoPublicKey->content(),
            OPENSSL_PKCS1_PADDING
        );
        return base64_encode($endcrypt);
    }
}
