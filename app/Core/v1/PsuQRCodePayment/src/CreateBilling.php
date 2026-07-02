<?php

namespace App\Core\v1\PsuQRCodePayment\src;

use App\Core\v1\PsuQRCodePayment\Builders\PaymentPayload;
use App\Core\v1\PsuQRCodePayment\Contracts\IBilling;
use App\Core\v1\PsuQRCodePayment\Contracts\IClient;
use App\Core\v1\PsuQRCodePayment\Models\CreateBillingResponse;
use App\Core\v1\PsuQRCodePayment\Models\SecurityHeader;
use App\Core\v1\PsuQRCodePayment\Requests\JsonRequest;

class CreateBilling
{
    protected URMOClient $client;
    public function __construct(IClient $clientFactory)
    {
        $this->client = $clientFactory->create();

    }

    protected function processResponse($body)
    {
        return new CreateBillingResponse(json_decode($body, true));
    }

    public function process(IBilling $billing)
    {
        info("create_bill :: " . json_encode($billing->toArray()));
        $payload = new PaymentPayload($billing);
        $bill = new JsonRequest(
            '/mas/v2/billing/create',
            $payload,
            new SecurityHeader
        );
        return $this->processResponse($this->client->send($bill));
    }
}
