<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

use Illuminate\Support\Facades\DB;

class CountDistinctBuilder extends ColumnBaseProcess
{
    public function process($builder)
    {
        foreach ($this->columns as $key => $value) {
            $k = is_string($key) ? $key : $value;
            $builder->addSelect(DB::raw('count(DISTINCT ' . $k . ') as ' . $value));
        }
        return $builder;
    }
}
