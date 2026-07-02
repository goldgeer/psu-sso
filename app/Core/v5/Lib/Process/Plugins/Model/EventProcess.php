<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Contract\Features\IEventable;

class EventProcess
{
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function process(IEventable $model)
    {
        $model->events()->create($this->data);
        return $model;
    }
}
