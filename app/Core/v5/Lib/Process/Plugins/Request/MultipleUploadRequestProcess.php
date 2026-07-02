<?php

namespace App\Core\v5\Lib\Process\Plugins\Request;

use Illuminate\Http\Request;

class MultipleUploadRequestProcess
{
    protected string $saveField;
    protected  string $destination ;
    protected string $uploadField;

    public function __construct(string $saveField, string $destination = 'storage', string $uploadField = 'upload')
    {
        $this->saveField = $saveField;
        $this->destination = 'storage/'.$destination;
        $this->uploadField = $uploadField;
    }

    public function process(Request $request)
    {
        if ($request->hasFile($this->uploadField)) {
            $uploads = [];
            foreach ($request->file($this->uploadField) as $file) {
                $uploads[] = $file->store($this->destination);
            }
            $request->merge([
                $this->saveField => $uploads
            ]);
        }
        return $request;
    }
}
