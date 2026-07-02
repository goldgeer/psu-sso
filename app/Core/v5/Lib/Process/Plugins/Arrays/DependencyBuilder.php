<?php

namespace App\Core\v5\Lib\Process\Plugins\Arrays;

use App\Core\v5\Util\DTO\SmartContext;

class DependencyBuilder
{
    protected array $transformers;
    public function __construct(array $transformers)
    {
        $this->transformers = $transformers;
    }

    public function process(array $data): SmartContext
    {

        $differenceData = array_diff_key($data, $this->transformers);
        $context = new SmartContext($differenceData);
        foreach ($this->transformers as $name => $transformer) {
            $value = $data[$name] ?? $data;
            if (is_callable($transformer)) {
                $context->setContext($name, $transformer($value));
            } elseif (is_array($value) && method_exists($transformer, 'list')) {
                $context->setContext($name, $transformer->list($value));
            } elseif (method_exists($transformer, 'id')) {
                $context->setContext($name, $transformer->id($value));
            } else {
                $context->setContext($name, $value);
            }
        }
        return $context;
    }
}
