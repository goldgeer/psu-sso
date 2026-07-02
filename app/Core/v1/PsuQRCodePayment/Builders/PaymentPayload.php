<?php

namespace App\Core\v1\PsuQRCodePayment\Builders;

use App\Core\v1\PsuQRCodePayment\Builders\Encryptors\PayloadEncryptor;
use App\Core\v1\PsuQRCodePayment\Builders\Encryptors\PrivateSignature;
use App\Core\v1\PsuQRCodePayment\Builders\Encryptors\SessionKeyEncryptor;
use App\Core\v1\PsuQRCodePayment\Certificates\URMOApiPublicKey;
use App\Core\v1\PsuQRCodePayment\Certificates\URMOPrivateKey;
use Illuminate\Contracts\Support\Arrayable;

class PaymentPayload implements Arrayable
{
    protected Arrayable $billing;
    protected string $sessionKey;
    protected string $nonce;
    public function __construct(Arrayable $billing, int $sessionKeyByte = 32, $nonceByte = 12)
    {
        $this->billing = $billing;
        $this->sessionKey = random_bytes($sessionKeyByte);
        $this->nonce = random_bytes($nonceByte);
    }

    public function toArray()
    {
        $pp = new PayloadEncryptor($this->sessionKey, $this->nonce);
        $sig = new PrivateSignature(new URMOPrivateKey);
        $ss = new SessionKeyEncryptor(new URMOApiPublicKey);

        return [
            'Payload' => $pp->encrypt($this->billing),
            'SessionKey' => $ss->encrypt($this->sessionKey),
            'Nonce' => base64_encode($this->nonce),
            'Signature' => $sig->signature($this->billing->toArray()),
        ];
    }

    public function info(): array
    {
        return [
            "billData" => $this->billing->toArray(),
            "base64SessionKey" => base64_encode($this->sessionKey),
            "base64Nonce" => base64_encode($this->nonce),
            "encryptPayload" => $this->toArray(),
        ];
    }
}
