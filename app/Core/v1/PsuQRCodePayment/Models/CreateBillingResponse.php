<?php

namespace App\Core\v1\PsuQRCodePayment\Models;

use App\Core\v5\Util\DTO\DTO;

class CreateBillingResponse extends DTO
{
    protected int $successReferenceCode;

    protected function rules(): array
    {
        return [
            'responseCode' => 'required|in:200',
            'successReferenceCode' => 'required',
        ];
    }

    public function referenceId(): int
    {
        return $this->successReferenceCode;
    }
}
