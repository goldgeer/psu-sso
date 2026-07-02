<?php

namespace App\Core\v5\Util\DTO;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use ReflectionClass;

abstract class DTO
{
    protected Collection $items;
    public function __construct(array $data)
    {
        $this->items = collect(
            $this->validate(
                $this->setup($data)
            )
        )
            ->merge($this->merge())
            ->filter(function ($item) {
                return $item != null;
            });
        $reflector = new ReflectionClass($this);
        $properties = $reflector->getProperties();
        foreach ($properties as $property) {
            if ($property->getName() != "items") {
                $this->{$property->getName()} = $this->items->get($property->getName());
            }
        }
    }
    abstract protected function rules(): array;

    public function merge(): array
    {
        return [];
    }

    public function attributes(array $attributes)
    {
        $this->items = $this->items->merge($attributes);
        return $this;
    }

    public function setup(array $data): array
    {
        return $data;
    }
    public function validate(array $data): array
    {
        $validate = Validator::make($data, collect($this->rules())->toArray());
        throw_if($validate->fails(), ValidationException::withMessages($validate->errors()->toArray()));
        return $data;
    }

    public function data(): array
    {
        return $this->items->toArray();
    }
}
