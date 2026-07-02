<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v1\PsuQRCodePayment\Contracts\IBilling;

class PMCBilling implements IBilling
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
        $CustomerCode,
        $CustomerName,
        $CustomerTax,
        $CustomerAddress,
        $CustomerEmail,
        $CustomerPhone,
        $Remark,
        $TotalAmount,
        $Reference,
        $OtherRef1,
        $OtherRef2,
        $CashierId,
        $DueDate,
        array $Details
    ) {
        $this->CustomerCode = $CustomerCode;
        $this->CustomerName = $CustomerName;
        $this->CustomerTax = $CustomerTax;
        $this->CustomerAddress = $CustomerAddress;
        $this->CustomerEmail = $CustomerEmail;
        $this->CustomerPhone = $CustomerPhone;
        $this->Remark = $Remark;
        $this->TotalAmount = $TotalAmount;
        $this->Reference = $Reference;
        $this->OtherRef1 = $OtherRef1;
        $this->OtherRef2 = $OtherRef2;
        $this->CashierId = $CashierId;
        $this->DueDate = $DueDate;
        $this->Details = $Details;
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
