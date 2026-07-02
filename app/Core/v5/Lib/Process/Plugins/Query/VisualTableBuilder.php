<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

use Illuminate\Support\Facades\DB;

class VisualTableBuilder
{
    public function process($builder)
    {
        return DB::table(DB::raw("(" . $builder->toSql() . ") as temps"))->mergeBindings($builder->getQuery());
    }
}
