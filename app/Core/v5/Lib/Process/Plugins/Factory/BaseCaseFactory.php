<?php

namespace App\Core\v5\Lib\Process\Plugins\Factory;

class BaseCaseFactory
{
    protected $validate;
    public function __construct(callable $validate)
    {
        $this->validate = $validate;
    }

    public function verify($data): bool
    {
        return ($this->validate)($data);
    }
}
