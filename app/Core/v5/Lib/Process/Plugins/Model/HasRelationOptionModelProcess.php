<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Lib\Process\ProcessPipeline;

class HasRelationOptionModelProcess
{
    protected string $relation;
    protected array $columns;
    protected string $table;
    protected ?ProcessPipeline $pipes = null;
    public function __construct(string $relation, ?array $columns, ?string $table = null)
    {
        $this->columns = $columns ?? [];
        $this->relation = $relation;
        $this->table = $table ?? $relation;
    }

    public static function of(string $relation, ?array $columns, ?string $table = null)
    {
        return new static($relation, $columns, $table);
    }

    public function pipes(array $extra)
    {
        $this->pipes = ProcessPipeline::of($extra);
        return $this;
    }

    public function process($context)
    {
        if (!$this->columns) {
            return $context;
        }
        $context->whereHas($this->relation, function ($builder) {
            foreach ($this->columns as $raw_key => $value) {
                $key = str_replace($this->relation . "_", "", $raw_key);
                if (is_array($value)) {
                    $builder->whereIn($this->table . "." . $key, $value);
                } else {
                    $builder->where($this->table . "." . $key, $value);
                }
            }
            if ($this->pipes) {
                $this->pipes->process($builder);
            }
        });

        return $context;
    }
}
