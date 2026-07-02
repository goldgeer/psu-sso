<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

class CastToArray
{
    protected string $key;
    public function __construct(string $key)
    {
        $this->key = $key;
    }

    public function process(array $context): array
    {
        if (!is_array($context[$this->key])) {
            $context[$this->key] = [$context[$this->key]];
        }
        return $context;
    }
}
