<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

use App\Core\v5\Contract\Features\ICreatorFeature;

class CreateFactory
{
    protected array $attributes;

    public function __construct(array $attributes)
    {
        $this->attributes = $attributes;
    }

    public function process(ICreatorFeature $context)
    {
        return $context->create($this->attributes);
    }
}
