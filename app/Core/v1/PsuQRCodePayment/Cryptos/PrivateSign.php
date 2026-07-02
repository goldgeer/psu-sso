<?php

namespace App\Core\v1\PsuQRCodePayment\Cryptos;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use Exception;

class PrivateSign
{
    protected ICertificate $certificate;
    public function __construct(ICertificate $certificate)
    {
        $this->certificate = $certificate;
    }

    public function crypt(string $data, int $algorithm = OPENSSL_ALGO_SHA256)
    {
        throw_unless(openssl_sign($data, $signature, $this->certificate->content(), $algorithm),new Exception("RSA signing failed"));
        return $signature;
    }
}
