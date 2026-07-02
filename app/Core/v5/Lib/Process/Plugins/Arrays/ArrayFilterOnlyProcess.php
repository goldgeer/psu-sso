<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

class ArrayFilterOnlyProcess
{
    protected array $fillable;
    public function __construct(array $fillable)
    {
        $this->fillable = $fillable;
    }
    public function process(array $data): array
    {
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
