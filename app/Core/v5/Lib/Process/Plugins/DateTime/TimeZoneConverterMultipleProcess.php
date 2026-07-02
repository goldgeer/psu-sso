<?php

namespace App\Core\v5\Lib\Process\Plugins\DateTime;

use App\Core\v5\Util\DateTime\TimeString;
use Illuminate\Support\Carbon;

class TimeZoneConverterMultipleProcess
{
    protected array $dateFieldName;
    protected string $timeZone;

    public function __construct(array $dateFieldName, string $timeZone = 'Asia/Bangkok')
    {
        $this->dateFieldName = $dateFieldName;
        $this->timeZone = $timeZone;
    }

    public function process(array $data): array
    {
        foreach ($this->dateFieldName as $field) {
            if (isset($data[$field])) {
                $date = Carbon::parse($data[$field])->setTimezone($this->timeZone);
                $data[$field] = $date->toDateTimeString();
            }
        }

        return $data;
    }
}
