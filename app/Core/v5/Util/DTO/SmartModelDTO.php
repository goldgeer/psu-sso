<?php

namespace App\Core\v5\Util\DTO;

use App\Core\v5\Contract\Data\IAttribute;
use App\Core\v5\Contract\Data\IModel;
use Illuminate\Database\Eloquent\Model;

class SmartModelDTO extends SmartDTO implements IModel
{
    protected Model $id;

    public function model(): Model
    {
        return $this->id;
    }
}
