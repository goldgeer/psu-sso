<?php

namespace App\Core\v1\PsuQRCodePayment\src\Factory;

use App\Core\v1\PsuQRCodePayment\Models\CreateBillingResponse;
use App\Core\v1\PsuQRCodePayment\src\QrCodeEnquery;

class UrmoQrCodeFactory
{
    public function process(CreateBillingResponse $response): array
    {
        $qrcodeEnquery = new QrCodeEnquery(new ClientFactory);
        return [
            'mas_id' => $response->referenceId(),
            'qrcode_string' => $qrcodeEnquery->id($response->referenceId()),
        ];
    }
}
