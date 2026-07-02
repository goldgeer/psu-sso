<?php

namespace App\Core\v5\Util\Response;

use App\Core\v5\Lib\Process\ProcessPipeline;

class ResponseTransformer extends BaseResponse
{
    protected $data;
    protected array $transformers = [];
    public function __construct($data, array $transformers = [])
    {
        $this->data = $data;
        $this->transformers = $transformers;
    }

    public static function of($data, array $transformers = []) :ResponseTransformer {
        return new static($data,$transformers);
    }
    protected function response()
    {
        return ProcessPipeline::of($this->transformers)->process($this->data);
    }
}
