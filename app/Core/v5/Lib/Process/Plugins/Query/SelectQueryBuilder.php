<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;


class SelectQueryBuilder
{
    protected array $columns;
    public function __construct(?array $columns, array $custom = [])
    {
        $columns = $columns ?? [];
        $diff = array_diff($columns, array_keys($custom));
        $exist = array_values(array_intersect_key($custom, array_flip($columns)));

        $this->columns = array_merge($diff, $exist);
    }
    public function process($builder)
    {
        if (!$this->columns) {
            return $builder;
        }
        return $builder->addSelect($this->columns);
    }
}
