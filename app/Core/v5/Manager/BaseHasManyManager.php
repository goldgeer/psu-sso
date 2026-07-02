<?php

namespace App\Core\v5\Manager;

use App\Core\v5\Contract\Features\ICreatorFeature;

class BaseHasManyManager extends HasManyManager implements ICreatorFeature
{
    public function create(array $attributes)
    {
        return $this->relation->create($attributes);
    }
}
