<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

class NotInOptionProcess
{
    protected array $columns;
    public function __construct(?array $columns)
    {
        $this->columns = $columns ?? [];
    }

    public function process($context)
    {
        foreach ($this->columns as $key => $value) {
            $column = explode("_extra_option", $key)[0];
            $context->whereNotIn($column, $value);
        }
        return $context;
    }
}
