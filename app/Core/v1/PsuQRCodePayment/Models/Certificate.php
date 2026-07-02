<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Contracts\ICertificate;
use Exception;

class Certificate implements ICertificate
{
    protected string $path;

    public function __construct(string $realPath)
    {
        throw_unless(file_exists($realPath), new Exception("Certificate File Not exist"));
        $this->path = $realPath;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function content()
    {
        return file_get_contents($this->path);
        //return openssl_x509_read(file_get_contents($this->path));
    }
}
