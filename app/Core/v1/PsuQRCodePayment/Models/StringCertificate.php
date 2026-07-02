<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use Exception;

class StringCertificate implements ICertificate
{
    protected string $content;
    public function __construct(string $certificateString)
    {
        $this->content = $this->stringToCertificate($certificateString);
    }

    protected function stringToCertificate(string $content): string
    {
        return str_replace('"', '', str_replace("\\n", "\n", $content));
    }

    public function content()
    {
        $content = openssl_x509_read($this->content);
        throw_unless($content, new Exception("Invali StringCertificate SSL"));
        return $content;
    }
}
