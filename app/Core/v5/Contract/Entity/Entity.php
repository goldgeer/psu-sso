<?php

namespace App\Core\v5\Contract\Entity;

use App\Core\v5\Contract\Features\ISaveFeature;

interface Entity extends ISaveFeature
{
    public function fill($attribures);
}
