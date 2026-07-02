<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

class ArrayFilledProcess
{
    protected array $filled;
    public function __construct(array $filled)
    {
        $this->filled = $filled;
    }

    public function process(array $context): array
    {
        return array_merge($this->filled, $context);
    }
}
