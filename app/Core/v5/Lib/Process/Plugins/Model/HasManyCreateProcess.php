<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class HasManyCreateProcess
{
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function process(HasMany $context)
    {
        return $context->create($this->data);
    }
}
