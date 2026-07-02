<?php

namespace  App\Core\v5\Lib\Process\Plugins\Query;

class CustomOrderBuilder
{
    protected array $columns;
    protected string $orderType;
    public function __construct(?array $columns, array $custom = [], ?string $orderType = 'desc')
    {
        $this->orderType = $orderType ?? 'desc';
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
        foreach ($this->columns as $column) {
            $builder->orderBy($column, $this->orderType);
        }
        return $builder;
    }
}
