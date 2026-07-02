<?php

namespace App\Core\v1\PsuQRCodePayment\Cryptos;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use Exception;

class PublicEncrypt
{
    protected ICertificate $certificate;
    public function __construct(ICertificate $certificate)
    {
        $this->certificate = $certificate;

    }

    public function crypt(string $data, int $padding = OPENSSL_PKCS1_PADDING)
    {
        
        throw_unless(openssl_public_encrypt($data, $crypt, $this->certificate->content(), $padding),new Exception("Public key Encrypt error"));
        return $crypt;
    }
}
