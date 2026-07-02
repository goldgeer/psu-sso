<?php

namespace App\Core\v5\Util\DTO;

use App\Core\v5\Contract\Data\IData;
use App\Core\v5\Contract\Features\IdentifyFeature;
use Illuminate\Database\Eloquent\Model;

class ManagerModelDTO implements IData
{
    protected array $data;

    protected Model $manager;
    public function __construct(array $data, string $manager_key, IdentifyFeature $identifier)
    {
        $this->data = array_diff_key($data, array_flip([$manager_key]));
        $this->manager = $identifier->id($data[$manager_key]);
    }

    public function attributes(): array
    {
        return $this->data;
    }

    public function data(): array
    {
        return $this->data;
    }

    public function manager(): Model
    {
        return $this->manager;
    }
}
