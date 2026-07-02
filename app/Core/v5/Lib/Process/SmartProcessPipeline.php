<?php

namespace App\Core\v5\Lib\Process;

class SmartProcessPipeline
{
    protected array $processes;

    public function __construct(array $processes)
    {
        $this->processes = $processes;
    }

    public function __invoke($data)
    {
        return $this->process($data);
    }

    public static function of(array $processes)
    {
        return new static($processes);
    }

    public function process($data)
    {
        return array_reduce(
            $this->processes,
            function ($carry, $process) {
                return  is_callable($process) ? $process($carry) : $process->process($carry);
            },
            $data
        );
    }
}
