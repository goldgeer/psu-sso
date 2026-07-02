<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

class OrOptionQueryBuilder extends ColumnBaseProcess
{
    public function process($builder)
    {
        return $builder->where(function ($builder) {
            foreach ($this->columns as $key => $value) {
                $column = explode("_extra_option", $key)[0];
                if (strpos($value, '%') !== false) {
                    $builder->OrWhere($column, 'like', $value);
                } else {
                    $builder->OrWhere($column, $value);
                }
            }
        });
    }
}
