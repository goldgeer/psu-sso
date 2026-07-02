<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class ModelCollectionMapProcess
{
    protected $itemable;
    protected $process;
    public function __construct(callable $itemable, $process)
    {
        $this->itemable = $itemable;
        $this->process = $process;
    }
    public function process($context)
    {
        $collection = ($this->itemable)($context);
        $collection->each(fn($item) => $this->process->process($item));
        return $context;
    }
}
