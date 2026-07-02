<?php

namespace App\Core\v1\PsuQRCodePayment\Builders\Encryptors;

use Illuminate\Contracts\Support\Arrayable;

class PayloadEncryptor
{
    protected $sessionKey;
    protected $nonce;
    public function __construct($sessionKey, $nonce)
    {
        $this->sessionKey = $sessionKey;
        $this->nonce = $nonce;
    }

    public function encrypt(Arrayable $data)
    {
        $tag = '';
        $cipherText = openssl_encrypt(
            json_encode($data->toArray(),JSON_UNESCAPED_UNICODE),
            'aes-256-gcm',
            $this->sessionKey,
            OPENSSL_RAW_DATA, //OPENSSL_ZERO_PADDING
            $this->nonce,
            $tag,
            env("URMO_HOST"),
            16
        );
        //dd(strlen($this->sessionKey));
        return base64_encode($cipherText . $tag);
    }
}
