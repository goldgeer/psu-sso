<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ValidateProcess
{
    protected array $rules;
    protected array $messages;
    public function __construct(array $rules, array $messages = [])
    {
        $this->rules = $rules;
        $this->messages = $messages;
    }

    public function process(array $data): array
    {
        $validation = Validator::make($data, $this->rules, $this->messages);
        throw_if($validation->fails(), ValidationException::withMessages($validation->errors()->toArray()));
        return $data;
    }
}
