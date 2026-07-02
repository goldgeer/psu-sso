<?php

namespace App\Core\v1\PsuQRCodePayment\Builders\Encryptors;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;

class PrivateSignature
{
    protected ICertificate $privateKey;
    public function __construct(ICertificate $privateKey)
    {
        $this->privateKey = $privateKey;
    }

    public function signature($data)
    {
        $signature = '';
        //dd(unpack('C*',json_encode($data)),json_encode($data));
        openssl_sign(pack('C*',...unpack('C*',json_encode($data))), $signature, $this->privateKey->content(), OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }
}
