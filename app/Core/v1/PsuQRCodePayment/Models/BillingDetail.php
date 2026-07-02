<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

class BillingDetail
{
    private $lineOrder;
    private $receiptItemName;
    private $revenueItemCode;
    private $amount;

    public function __construct($lineOrder, $receiptItemName, $revenueItemCode, $amount)
    {
        $this->lineOrder = $lineOrder;
        $this->receiptItemName = $receiptItemName;
        $this->revenueItemCode = $revenueItemCode;
        $this->amount = $amount;
    }

    public function toArray()
    {
        return [
            'LineOrder' => $this->lineOrder,
            'ReceiptItemName' => $this->receiptItemName,
            'RevenueItemCode' => $this->revenueItemCode,
            'Amount' => $this->amount,
        ];
    }


}

