<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Contracts\IClaim;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

class Claim implements Arrayable, IClaim
{
    protected $aid;
    protected $apikey;
    protected $clnid;
    protected $ctxid;
    protected $typ;
    protected $aud;
    protected $iss;
    protected $exp;
    protected $iat;
    protected $nbf;
    protected $unique_name;

    public function __construct(string $host, string $appId, string $clientId, string $apiKey)
    {
        $time = time();

        $this->aid = $appId;
        $this->apikey = $apiKey;
        $this->clnid = $clientId;
        $this->ctxid = (string) Str::uuid();
        $this->typ = "jwtapi";
        $this->aud = $host;
        $this->iss = $clientId;
        $this->exp = $time + (3600 * 10);
        $this->iat = $time;
        $this->nbf = $time - 3600;
        $this->unique_name = $clientId;
    }

    public function toArray(): array
    {
        return $this->attributes();
    }

    public function attributes(): array
    {
        return [
            'aid' => $this->aid,
            'apikey' => $this->apikey,
            'clnid' => $this->clnid,
            'ctxid' => $this->ctxid,
            'typ' => $this->typ,
            'aud' => $this->aud,
            'iss' => $this->iss,
            'exp' => $this->exp,
            'iat' => $this->iat,
            'nbf' => $this->nbf,
            'unique_name' => $this->unique_name,
        ];
    }
}
