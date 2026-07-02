<?php

namespace App\Core\v5\Util\DTO;

use App\Core\v5\Contract\Data\IData;
use Illuminate\Database\Eloquent\Model;

class SmartProvider implements IData
{
    protected array $data;
    protected array $context;
    public function __construct(array $data, array $transformers = [])
    {
        $this->data = array_diff_key($data, $transformers);
        foreach ($transformers as $name => $transformer) {
            if (!array_key_exists($name, $data) || $data[$name] === null) {
                continue;
            }
            $value = $data[$name];
            if (is_callable($transformer)) {
                $this->context[$name] = $transformer($value);
            } elseif (is_array($value) && method_exists($transformer, 'list')) {
                $this->context[$name] = $transformer->list($value);
            } elseif (method_exists($transformer, 'id')) {

                $this->context[$name] = $transformer->id($value);
            } else {
                $this->context[$name] = $value;
            }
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
    public function read(string $context)
    {
        return $this->context[$context];
    }

    public function setContext(string $name, $value)
    {
        $this->context[$name] = $value;
        return $this;
    }

    public function contextBuilder(string $name,callable $builder)
    {
        $this->context[$name] = $builder($this);
        return $this;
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
