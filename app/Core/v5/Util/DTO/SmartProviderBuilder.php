<?php

namespace App\Core\v5\Util\DTO;

class SmartProviderBuilder
{
    protected  $input;
    protected  $builder;
    public function __construct(callable $input, callable $builder)
    {
        $this->input = $input;
        $this->builder = $builder;
    }

    public function process($context)
    {
        $input = ($this->input)($context);
        $builder = ($this->builder)($input ,$context);
        foreach ($builder as $key => $value) {
            $context->setContext($key, $value);
        }
        return $context;
    }
}
