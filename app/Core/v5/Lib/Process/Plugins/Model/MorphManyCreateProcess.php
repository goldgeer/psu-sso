<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Relations\MorphMany;

class MorphManyCreateProcess
{
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function process(MorphMany $context)
    {
        return $context->create($this->data);
    }
}
