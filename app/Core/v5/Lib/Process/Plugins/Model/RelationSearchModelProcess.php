<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class RelationSearchModelProcess
{
    protected string $relation;
    protected array $columns;
    protected ?string $search;

    public function __construct(string $relation, array $columns, ?string $search)
    {
        $this->columns = $columns;
        $this->search = $search;
        $this->relation = $relation;
    }

    public function process($context)
    {
        if (!$this->search) {
            return $context;
        }
        $context->whereHas($this->relation, function ($builder) {
            $builder->where(function ($builder) {
                foreach ($this->columns as $column) {
                    $builder->orWhere($column, 'like', '%' . $this->search . '%');
                }
            });
        });

        return $context;
    }
}
