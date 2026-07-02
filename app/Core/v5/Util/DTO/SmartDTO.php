<?php

namespace App\Core\v5\Util\DTO;

use App\Core\v5\Contract\Data\IData;
use ReflectionClass;

class SmartDTO implements IData
{
    protected array $data;
    public function __construct(array $data, array $transformers = [])
    {
        $reflector = new ReflectionClass($this);
        $names = array_filter(array_map(fn($prop) => $prop->getName(),  $reflector->getProperties()), fn($name) => $name != 'data' && isset($data[$name]));
        $this->data = array_diff_key($data, $transformers, array_flip($names));
        foreach ($names as $name) {
            $this->{$name} =  (isset($transformers[$name]) && method_exists($transformers[$name], 'id')) ? $transformers[$name]->id($data[$name]) : $data[$name];
        }
    }

    public function attributes(): array
    {
        return $this->data;
    }

    public function data(): array
    {
        return $this->data;
    }
}
