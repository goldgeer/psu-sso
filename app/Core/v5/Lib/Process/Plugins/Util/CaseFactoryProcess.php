<?php

namespace App\Core\v5\Lib\Process\Plugins\Util;

use App\Core\v5\Contract\Features\ICaseFactory;
use App\Core\v5\Lib\Process\SmartProcessPipeline;

class CaseFactoryProcess
{
    protected array $cases;
    public function __construct(ICaseFactory ...$cases)
    {
        $this->cases = $cases;
    }

    public function process($context)
    {
        $factoriable = $this->cases[count($this->cases) - 1];
        foreach ($this->cases as $case) {
            if ($case->verify($context)) {
                $factoriable = $case;
                break;
            }
        }
        $processable = new SmartProcessPipeline($factoriable->factories());
        return $processable->process($context);
    }
}
