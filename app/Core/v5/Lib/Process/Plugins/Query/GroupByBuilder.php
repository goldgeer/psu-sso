<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

class GroupByBuilder extends ColumnBaseProcess
{
    public function process($builder)
    {
        if (!$this->columns) {
            return $builder;
        }
        $builder = $builder->addSelect($this->columns);
        $builder = $builder->groupBy($this->columns);
        return $builder;
    }
}
