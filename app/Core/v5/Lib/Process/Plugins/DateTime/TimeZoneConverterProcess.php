<?php

namespace App\Core\v5\Lib\Process\Plugins\DateTime;

use App\Core\v5\Util\DateTime\TimeString;
use Illuminate\Support\Carbon;

class TimeZoneConverterProcess
{
    protected string $dateFieldName;
    protected string $timeZone;

    public function __construct(string $dateFieldName, string $timeZone = 'Asia/Bangkok')
    {
        $this->dateFieldName = $dateFieldName;
        $this->timeZone = $timeZone;
    }

    public function process(array $data): array
    {
        if (!isset($data[$this->dateFieldName])) return $data;
        $date = Carbon::parse($data[$this->dateFieldName])->setTimezone($this->timeZone);
        $data[$this->dateFieldName] = $date->toDateTimeString();
        return $data;
    }
}
