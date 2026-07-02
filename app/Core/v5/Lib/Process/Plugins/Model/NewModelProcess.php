<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

use App\Core\v5\Contract\Features\INewFeature;
use Illuminate\Database\Eloquent\Model;

class NewModelProcess
{
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    public function process(INewFeature $feature): Model
    {
        return $feature->new($this->data);
    }
}
