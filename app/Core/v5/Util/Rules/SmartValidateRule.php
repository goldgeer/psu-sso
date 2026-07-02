<?php

namespace App\Core\v5\Util\Rules;

class SmartValidateRule
{
    protected array $rules;

    public function __construct(array $rules = [])
    {
        $this->rules = array_merge_recursive($rules, $this->rules());
    }

    public function __invoke(): array
    {
        return $this->rules;
    }

    protected function rules(): array
    {
        return [];
    }
}
