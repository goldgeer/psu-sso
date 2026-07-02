<?php

namespace App\Core\v5\Lib\Process\Plugins\Request;

use App\Imports\ExcelImporter;
use Illuminate\Http\Request;

class UploadExcelRequestProcess
{
    protected string $saveField;
    protected string $uploadField;
    public function __construct(string $saveField = 'excel', string $uploadField = 'upload')
    {
        $this->saveField = $saveField;
        $this->uploadField = $uploadField;
    }
    public function process(Request $request): Request
    {
        if ($request->hasFile($this->uploadField)) {
            $file = is_array($request->file($this->uploadField)) ? $request->file($this->uploadField)[0] : $request->file($this->uploadField);
            $import = (new ExcelImporter)->toArray($file);
            $request->merge([
                $this->saveField => $import[0]
            ]);
        }
        return $request;
    }
}
