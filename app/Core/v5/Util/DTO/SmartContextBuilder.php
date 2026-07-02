<?php

namespace App\Core\v5\Util\DTO;

class SmartContextBuilder
{
    protected array $userContexts;
    protected $inputable;
    public function __construct(callable $inputable, array $userContexts)
    {
        $this->userContexts = $userContexts;
        $this->inputable = $inputable;
    }

    public function process(SmartContext $smartContext): SmartContext
    {
        $input = ($this->inputable)($smartContext);
        foreach ($this->userContexts as $key => $valueable) {
            $smartContext->setContext($key, $valueable($input, $smartContext));
        }
        return $smartContext;
    }
}
