<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Contract\Data\IData;
use App\Core\v5\Contract\Features\ICreatorFeature;
use Illuminate\Database\Eloquent\Model;

class CreateModelProcess
{
    protected ICreatorFeature $feature;
    public function __construct(ICreatorFeature $feature)
    {
        $this->feature = $feature;
    }
    public function process(IData $context): Model
    {
        return $this->feature->create($context->data());
    }
}
