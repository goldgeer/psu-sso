<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

class ArrayMergeProcess
{
    protected array $data;

    protected bool $override;

    public function __construct(array $data, bool $override = true)
    {
        $this->data = $data;
        $this->override = $override;
    }

    public function process(array $context)
    {
        return $this->override ? array_merge($context, $this->data) : array_merge_recursive($context, $this->data);
    }
}
