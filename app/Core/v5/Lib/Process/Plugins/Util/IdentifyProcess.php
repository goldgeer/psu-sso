<?php
namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Contract\Features\IdentifyFeature;

class IdentifyProcess
{
    protected $id;
    public function __construct($id)
    {
        $this->id = $id;
    }

    public function process(IdentifyFeature $context)
    {
        return $context->id($this->id);
    }
}
