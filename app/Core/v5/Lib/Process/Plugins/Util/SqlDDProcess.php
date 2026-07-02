<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class SqlDDProcess
{
    public function process($data)
    {
        dd($data->toSql());
    }
}
