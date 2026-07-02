<?php

namespace App\Core\v1\PsuQRCodePayment\Cryptos;

use Exception;

class OpenSSLEncrypt
{
    protected string $passphrase;
    protected string $cipher_algo;
    protected string $aad;
    protected string $iv;
    protected int $tag_length;
    protected int $option;
    public function __construct(
        string $passphrase,
        string $cipher_algo = 'aes-256-gcm',
        string $aad = "",
        string $iv = "",
        int $tag_length = 16,
        int $option = OPENSSL_RAW_DATA

    ) {
        $this->passphrase = $passphrase;
        $this->cipher_algo = $cipher_algo;
        $this->aad = $aad;
        $this->iv = $iv;
        $this->tag_length = $tag_length;
        $this->option = $option;
    }

    public function crypt(string $data)
    {
        $cipherText = openssl_encrypt($data, $this->cipher_algo, $this->passphrase, $this->option, $this->iv, $tag, $this->aad, $this->tag_length);
        throw_unless($cipherText, new Exception("Encrypt Error"));
        return $cipherText . $tag;
    }
}
