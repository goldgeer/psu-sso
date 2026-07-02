<?php

namespace App\Core\v5\Util\DateTime;

use Exception;
use Illuminate\Support\Facades\Validator;

class TimeString
{
    public $hour;
    public $minute;
    public $second;

    public function __construct(string $time, string $divider = ":")
    {
        $timeExplode = explode($divider, $time);

        $timeArray = [
            'hour'   => (int)($timeExplode[0] ?? 0),
            'minute' => (int)($timeExplode[1] ?? 0),
            'second' => (int)($timeExplode[2] ?? 0),
        ];

        $validate = Validator::make($timeArray, [
            'hour'   => 'integer|min:0|max:23',
            'minute' => 'integer|min:0|max:59',
            'second' => 'integer|min:0|max:59',
        ]);

        throw_if($validate->fails(), new Exception("Invalid time"));

        $this->hour   = str_pad($timeArray['hour'], 2, '0', STR_PAD_LEFT);
        $this->minute = str_pad($timeArray['minute'], 2, '0', STR_PAD_LEFT);
        $this->second = str_pad($timeArray['second'], 2, '0', STR_PAD_LEFT);
    }
}
