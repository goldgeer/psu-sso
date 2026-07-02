<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

class DDProcess
{
    protected $data;
    public function __construct($data = null)
    {
        $this->data = $data;
    }
    public function process($data)
    {
        dd($data ,$this->data);
    }
}
