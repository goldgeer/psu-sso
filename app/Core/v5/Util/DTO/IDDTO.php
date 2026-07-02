<?php

namespace App\Core\v5\Util\DTO;

class IDDTO extends DTO
{
    public $id;

    protected function rules(): array
    {
        return [
            'id' => 'required',
        ];
    }

    public function id()
    {
        return $this->id;
    }
}
