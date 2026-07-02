<?php

namespace App\Core\v1\PsuQRCodePayment\src;

use App\Core\v1\PsuQRCodePayment\Contracts\IClient;
use App\Core\v1\PsuQRCodePayment\Models\PaymentDetail;
use App\Core\v1\PsuQRCodePayment\Models\SecurityHeader;
use App\Core\v1\PsuQRCodePayment\Requests\GetRequest;

class UrmoEnquery
{
    protected URMOClient $client;
    public function __construct(IClient $clientFactory)
    {
        $this->client = $clientFactory->create();
    }
    protected function processResponse($body)
    {
        return new PaymentDetail(json_decode(json_decode($body, true), true));
    }
    public function id(int $id)
    {
        $response = $this->client->send(new GetRequest('/mas/v2/billing/enquiry/', new SecurityHeader, [
            'billId' => $id,
        ]));
        return $this->processResponse($response);
    }
}
