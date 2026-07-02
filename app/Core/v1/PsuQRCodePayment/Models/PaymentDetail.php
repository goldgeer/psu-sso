<?php

namespace App\Core\v1\PsuQRCodePayment\Models;


class PaymentDetail
{
    protected string $CustomerName;
    protected string $CustomerEmail;
    protected string $Reference;
    protected ?string $CustomerCode;
    protected string $Remark;
    protected  $PaymentDocRef;
    protected ?string $CustomerAddress;
    protected ?string $CustomerPhone;
    protected ?string $CustomerTax;
    protected ?int $PaymentStatus;
    protected $PaymentDatetime;
    protected float $TotalAmount;
    protected ?float $PaidAmount;
    protected int $BillId;
    protected string $DueDate;
    protected $OtherRef1;
    protected $OtherRef2;
    protected ?float $BalanceAmount;
    protected ?string $PaymentDescription;

    protected function rules(): array
    {
        return [
            'BillId' => 'required',
        ];
    }

    public function status(): int
    {
        return $this->PaymentStatus;
    }

    public function paymentIsValid(): bool
    {
        return $this->PaymentStatus == 2 &&  $this->TotalAmount == $this->PaidAmount;
    }
}
