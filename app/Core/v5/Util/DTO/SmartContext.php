<?php

namespace App\Core\v5\Util\DTO;

class SmartContext
{
    protected array $data;
    protected array $context;
    public function __construct(array $data, array $context = [])
    {
        $this->data = $data;
        $this->context = $context;
    }

    public function setContext(string $key, $value)
    {
        $this->context[$key] = $value;
        return $this;
    }
    public function attributes(): array
    {
        return $this->data;
    }

    public function read(string $context)
    {
        return $this->context[$context];
    }


    public function attribute(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function only(array $select)
    {
        return array_intersect_key($this->data, array_flip($select));
    }
}
