<?php

namespace App\Core\v5\Lib\Process\Plugins\Request;

use Illuminate\Http\Request;

class SingleUploadRequestProcess
{
    protected string $saveField;
    protected  string $destination = 'storage';
    protected string $uploadField = 'upload';

    public function __construct(string $saveField, string $destination = 'storage', string $uploadField = 'upload')
    {
        $this->saveField = $saveField;
        $this->destination = 'storage/'.$destination;
        $this->uploadField = $uploadField;
    }

    public function process(Request $request)
    {
        if ($request->hasFile($this->uploadField)) {
            $upload = is_array($request->file($this->uploadField)) ?$request->file($this->uploadField)[0]->store($this->destination): $request->file($this->uploadField)->store($this->destination);
            $request->merge([
                $this->saveField => str_replace('public','storage',$upload)
            ]);
        }
        return $request;
    }
}
