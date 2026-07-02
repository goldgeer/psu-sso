<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Certificates\URMOPrivateKey;
use App\Core\v1\PsuQRCodePayment\src\JWTToken;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

class SecurityHeader implements Arrayable
{
    protected array $headers;
    public function __construct()
    {

        $this->headers = [
            'Authorization' => 'jwtapi ' . $this->token()->endcode($this->claim()),
            'Accept' => 'application/json',
            'content-type' => 'application/json',
            'request_uid' => (string) Str::uuid(),
            'application_id' => env("URMO_APP_ID"),
        ];
    }

    protected function token(): JWTToken
    {
        return new JWTToken(new URMOPrivateKey);
    }

    protected function claim(): Claim
    {
        return new Claim(
            env("URMO_HOST"),
            env("URMO_APP_ID"),
            env("URMO_CLIENT_ID"),
            env("URMO_API_KEY"),
        );
    }

    public function toArray()
    {
        return $this->headers;
    }
}
