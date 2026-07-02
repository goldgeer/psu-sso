<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class LoadMorphProcess
{

    protected string $relation;
    protected array $load;

    public function __construct(string $relation, array $load)
    {
        $this->relation = $relation;
        $this->load = $load;
    }

    public function process($context)
    {

        return $context->loadMorph($this->relation ,$this->load);
    }
}