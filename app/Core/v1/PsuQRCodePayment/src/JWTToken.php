<?php

namespace App\Core\v1\PsuQRCodePayment\src;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use App\Core\v1\PsuQRCodePayment\Contracts\IClaim;
use App\Core\v1\PsuQRCodePayment\Models\Certificate;
use Firebase\JWT\JWT;

class JWTToken
{
    protected ICertificate $certificate;
    protected string $alg;
    public function __construct(ICertificate $certificate, string $alg = 'RS256')
    {
        $this->certificate = $certificate;
        $this->alg = $alg;
    }
    public function endcode(IClaim $claim): string
    {
        return JWT::encode(
            $claim->attributes(),
            $this->certificate->content(),
            $this->alg
        );
    }
}
