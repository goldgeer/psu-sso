<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class HasManyDeleteProcess
{
    public function process(HasMany $context)
    {
        return $context->delete();
    }
}
