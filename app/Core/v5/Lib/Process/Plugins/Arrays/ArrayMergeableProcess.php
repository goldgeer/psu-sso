<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

class ArrayMergeableProcess
{
    protected  $mergeable;

    protected bool $override;

    public function __construct(callable $mergeable, bool $override = true)
    {
        $this->mergeable = $mergeable;
        $this->override = $override;
    }

    public function process(array $context)
    {
        $merge = ($this->mergeable)($context);
        if(!is_array($merge)) return $context;
        return $this->override ? array_merge($context, $merge) : array_merge_recursive($context, $merge);
    }
}
