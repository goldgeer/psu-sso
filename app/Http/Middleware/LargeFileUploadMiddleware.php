<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LargeFileUploadMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        ini_set('upload_max_filesize', '100M');  // max single file
        ini_set('post_max_size', '110M');        // must be >= upload_max_filesize
        ini_set('memory_limit', '512M');         // critical for image processing
        ini_set('max_execution_time', '300');    // seconds
        ini_set('max_input_time', '300');
        return $next($request);
    }
}
