<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Lib\Process\ProcessPipeline;

class MapProcessPipeline
{
    protected $mapable;
    protected $pipeable;

    public function __construct(callable $mapable, callable $pipeable)
    {
        $this->mapable = $mapable;
        $this->pipeable = $pipeable;
    }

    public function process($context)
    {
        $pipes = [];
        $items = ($this->mapable)($context);
        foreach ($items as $item) {
            $subItems = ($this->pipeable)($item, $context);
            foreach ($subItems as $subItem) {
                $pipes[] = $subItem;
            }
        }
        return (new ProcessPipeline($pipes))->process($context);
    }
}
