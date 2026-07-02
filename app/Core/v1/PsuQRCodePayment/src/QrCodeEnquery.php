<?php

namespace App\Core\v1\PsuQRCodePayment\src;

use App\Core\v1\PsuQRCodePayment\Contracts\IClient;
use App\Core\v1\PsuQRCodePayment\Models\SecurityHeader;
use App\Core\v1\PsuQRCodePayment\Requests\GetRequest;

class QrCodeEnquery
{
    protected URMOClient $client;
    protected int $width;
    protected int $height;
    public function __construct(IClient $clientFactory, int $width = 400, ?int $height = null)
    {
        $this->client = $clientFactory->create();
        $this->width = $width;
        $this->height = $height ?? $width;
    }
    protected function processResponse($body)
    {
        return json_decode($body, true);
    }
    public function id(int $id)
    {
        $response = $this->client->send(new GetRequest('/mas/v2/billing/qr/', new SecurityHeader, [
            'billId' => $id,
            'width' => $this->width,
            'height' => $this->height,
        ]));

        return $this->processResponse($response);
    }
}
