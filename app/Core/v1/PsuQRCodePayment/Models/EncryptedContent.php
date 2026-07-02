<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Certificates\URMOPrivateKey;
use App\Core\v1\PsuQRCodePayment\Cryptos\PrivateSign;
use Illuminate\Contracts\Support\Arrayable;

class EncryptedContent implements Arrayable
{
    protected string $payload;
    protected string $sessionKey;
    protected string $nonce;
    protected string $signature;

    public function __construct(string $payload, string $sessionKey, string $nonce)
    {
        $this->payload = base64_encode($payload);
        $this->sessionKey = base64_encode($sessionKey);
        $this->nonce = base64_encode($nonce);
        $this->signature = base64_encode($this->singer()->crypt($this->payload));
    }

    protected function singer(): PrivateSign
    {
        return new PrivateSign(new URMOPrivateKey);
    }

    public function toArray()
    {
        return [
            'Payload' => $this->payload,
            'SessionKey' => $this->sessionKey,
            'Nonce' => $this->nonce,
            'Signature' => $this->signature,
        ];
    }
}
