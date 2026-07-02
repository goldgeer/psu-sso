<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class SearchModelProcess
{
    protected array $columns;
    protected ?string $search;

    public function __construct(array $columns, ?string $search)
    {
        $this->columns = $columns;
        $this->search = $search;
    }

    public function process($context)
    {
        if (!$this->search) {
            return $context;
        }
        return $context->where(function ($builder) {
            foreach ($this->columns as $column) {
                $builder->orWhere($column, 'like', '%' . $this->search . '%');
            }
        });
    }
}
