<?php

namespace App\Core\v5\Lib\Process\Plugins\Excel;

use App\Core\v5\Lib\Process\SmartProcessPipeline;
use App\Exports\ExcelExporter;
use Illuminate\Support\Collection;

class CollectionToExcelProcess
{
    protected array $headers;
    public function __construct(array $headers)
    {
        $this->headers = $headers;
    }

    public function process(Collection $data)
    {
        $pip = new SmartProcessPipeline([
            fn(array $context) => array_keys($context),
            fn(array $context) => array_flip($context),
            fn(array $context) => array_merge($context, array_intersect_key($this->headers, $context)),
            fn(array $context) => array_values($context),
            fn(array $context) => new ExcelExporter($data, $context),
        ]);
        return $pip->process($data[0]);
    }
}
