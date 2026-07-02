<?php

namespace App\Core\v5\Lib\Process\Plugins\Request;

use Illuminate\Http\Request;

class MergeUserRequestProcess
{
    protected string $field;
    public function __construct(string $field = 'user_id')
    {
        $this->field = $field;
    }
    public function process(Request $request)
    {
        $request->merge([
            $this->field => $request->user()->id,
        ]);
        return $request;
    }
}
