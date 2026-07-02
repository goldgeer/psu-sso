<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class ModelCollectionMapCallableProcess
{
    protected $itemable;
    protected $processable;
    public function __construct(callable $itemable, $processable)
    {
        $this->itemable = $itemable;
        $this->processable = $processable;
    }
    public function process($context)
    {
        $collection = ($this->itemable)($context);
        $collection->each($this->processable);
        return $context;
    }
}
