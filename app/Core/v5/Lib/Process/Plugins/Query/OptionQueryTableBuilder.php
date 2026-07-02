<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

use Illuminate\Database\Eloquent\Builder;

class OptionQueryTableBuilder
{
    protected array $columns;
    protected string $table;
    public function __construct(?array $columns, string $table)
    {
        $this->columns = $columns ?? [];
        $this->table = $table;
    }
    public function process(Builder $builder)
    {
        foreach ($this->columns as $key => $value) {

            $column = $this->table.'.'.explode("_extra_option", $key)[0];
            if ($value == 'NULL') {
                $builder->where(function ($builder) use ($column) {
                    $builder->whereNull($column)->orWhere($column, '');
                });
            } else if ($value == 'NOT_NULL') {
                $builder->where(function ($builder) use ($column) {
                    $builder->whereNotNull($column)->where($column, '<>', '');
                });
            } else {
                if (is_array($value)) {
                    //---------------------
                    if (in_array('NULL', $value)) {
                        $builder->orWhere($column, '');
                        $builder->orWhereNull($column);
                    }
                    //------------------------
                    $builder->whereSmartIn($column, $value);
                } else {
                    if (strpos($value, '%') !== false) {
                        $builder->where($column, 'like', $value);
                    } else if (strpos($value, '!!!') !== false) {
                        $v = str_replace('!!!', '', $value);
                        $builder->where($column, '<>', $v);
                    } else {
                        $builder->where($column, $value);
                    }
                }
            }
        }
        return $builder;
    }
}
