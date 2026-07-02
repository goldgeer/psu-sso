<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Lib\Process\ProcessPipeline;

class ModelCollectionPipelineProcess
{
    protected $collectionable;
    protected $process;
    public function __construct(callable $collectionable, callable $process)
    {
        $this->collectionable = $collectionable;
        $this->process = $process;
    }
    public function process($context)
    {
        $collection = ($this->collectionable)($context);
        $collection->each(fn($item) => (new ProcessPipeline(($this->process)($context)))->process($item));
        return $context;
    }
}
