<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class FindModelProcess
{
    protected $id;
    public function __construct($id)
    {
        $this->id = $id;
    }
    public function process($builder)
    {
        return $builder->findOrFail($this->id);
    }
}
