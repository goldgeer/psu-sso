<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;


class GetModelProcess
{
    public function process($builder)
    {
        return $builder->get();
    }
}
