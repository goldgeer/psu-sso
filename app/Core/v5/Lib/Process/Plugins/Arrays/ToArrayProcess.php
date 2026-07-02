<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

use Illuminate\Contracts\Support\Arrayable;

class ToArrayProcess
{
    public function process(Arrayable $context)
    {
        return $context->toArray();
    }
}
