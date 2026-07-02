<?php

namespace App\Core\v5\Util\DTO;

use ReflectionClass;

class CallableDTO
{
    protected array $data;
    public function __construct(array $data, array $transformers = [])
    {
        $reflector = new ReflectionClass($this);
        $names = array_filter(array_map(fn($prop) => $prop->getName(),  $reflector->getProperties()), fn($name) => $name != 'data' && isset($data[$name]));
        $this->data = array_diff_key($data, $transformers, array_flip($names));
        foreach ($names as $name) {
            $this->{$name} =  (isset($transformers[$name]) && is_callable($transformers[$name])) ? $transformers[$name]($data[$name]) : $data[$name];
        }
    }

    public function attributes(): array
    {
        return $this->data;
    }
}
