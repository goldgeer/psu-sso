<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class FirstModelProcess
{
    public function process($builder)
    {
        return $builder->firstOrFail();
    }
}
