<?php

namespace App\Core\v5\Lib\Process\Plugins\Query;

class HasMorphBuilder
{

    protected string $relation;
    protected  $builder;
    protected array $type;

    public function __construct(string $relation, array $type, callable $builder)
    {
        $this->relation = $relation;
        $this->builder = $builder;
        $this->type = $type;
    }

    public function process($context)
    {
        return $context->whereHasMorph($this->relation, $this->type, $this->builder);
    }
}
