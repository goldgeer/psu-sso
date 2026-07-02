<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Contracts\IBilling;
use Illuminate\Support\Str;

class SlipXBilling implements IBilling
{
    // Attributes
    private $CustomerCode;
    private $CustomerName;
    private $CustomerTax;
    private $CustomerAddress;
    private $CustomerEmail;
    private $CustomerPhone;
    private $Remark;
    private $TotalAmount;
    private $Reference;
    private $OtherRef1;
    private $OtherRef2;
    private $CashierId;
    private $DueDate;
    private array $Details;

    // Constructor
    public function __construct(
        string $CustomerCode,
        string $CustomerName,
        string $CustomerTax,
        string $CustomerAddress,
        string $CustomerEmail,
        string $CustomerPhone,
        string $Remark,
        float $TotalAmount,
        string $Reference,
        string $OtherRef1,
        string $OtherRef2,
        string $CashierId,
        string $DueDate,
        array $Details
    ) {
        $this->CustomerCode = $CustomerCode;
        $this->CustomerName = Str::safe($CustomerName);
        $this->CustomerTax = Str::safe($CustomerTax);
        $this->CustomerAddress = Str::safe($CustomerAddress);
        $this->CustomerEmail = Str::safe($CustomerEmail);
        $this->CustomerPhone = Str::safe($CustomerPhone);
        $this->Remark = $Remark;
        $this->TotalAmount = $TotalAmount;
        $this->Reference = $Reference;
        $this->OtherRef1 = $OtherRef1;
        $this->OtherRef2 = $OtherRef2;
        $this->CashierId = $CashierId;
        $this->DueDate = $DueDate;
        $this->Details = $this->createDetails($Details);
    }
    protected function OwnerAdminOffice(): string
    {
        return "01";
    }

    protected function OwnerWorkCenter(): string
    {
        return "08";
    }

    protected function OwnerSubWorkCenter(): string
    {
        return "08.822";
    }

    protected function AdminOffice(): string
    {
        return "01";
    }

    protected function WorkCenter(): string
    {
        return "08";
    }

    protected function SubWorkCenter(): string
    {
        return "08.822";
    }

    protected function FundTypeCode(): string
    {
        return "2";
    }

    protected function createDetails(array $input): array
    {
        $revenueCode = env('REVENUE_ITEM_CODE', 0);

        return array_map(function ($item, $index) use ($revenueCode) {
            return [
                'LineOrder' => $index + 1,
                'ReceiptItemName' => $item['ReceiptItemName'],
                'RevenueItemCode' => $revenueCode,
                'Amount' => $item['Amount'],
            ];
        }, $input, array_keys($input));
    }
    public function toArray(): array
    {
        return [
            'OwnerAdminOffice' => $this->OwnerAdminOffice(),
            'OwnerWorkCenter' => $this->OwnerWorkCenter(),
            'OwnerSubWorkCenter' => $this->OwnerSubWorkCenter(),
            'AdminOffice' => $this->AdminOffice(),
            'WorkCenter' => $this->WorkCenter(),
            'SubWorkCenter' => $this->SubWorkCenter(),
            'FundTypeCode' => $this->FundTypeCode(),
            //    'CustomerCode' => $this->CustomerCode,
            'CustomerName' => $this->CustomerName,
            'CustomerTax' => $this->CustomerTax,
            'CustomerAddress' => $this->CustomerAddress,
            'CustomerEmail' => $this->CustomerEmail,
            'CustomerPhone' => $this->CustomerPhone,
            'Remark' => $this->Remark,
            'TotalAmount' => $this->TotalAmount,
            'Reference' => $this->Reference,
            'OtherRef1' => $this->OtherRef1,
            'OtherRef2' => $this->OtherRef2,
            'CashierId' => $this->CashierId,
            'DueDate' => $this->DueDate,
            'Details' => $this->Details,
        ];
    }

}
