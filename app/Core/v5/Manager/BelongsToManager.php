<?php

namespace App\Core\v5\Manager;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BelongsToManager
{

    protected BelongsTo $relation;
    public function __construct(BelongsTo $relation)
    {
        $this->relation = $relation;
    }

    public function model()
    {
        return $this->relation->getParent();
    }
}
