<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

class ColumnBaseProcess
{
    protected array $columns;

    public function __construct(?array $columns)
    {
        $this->columns = $columns ?? [];
    }
}
