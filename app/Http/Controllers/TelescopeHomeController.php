<?php

namespace App\Http\Controllers;

use Laravel\Telescope\Http\Controllers\HomeController;
use Laravel\Telescope\Telescope;
use Illuminate\Support\Str;

class TelescopeHomeController extends HomeController
{
/**
 * Display the Telescope view.
 *
 * @return \Illuminate\Http\Response
 */
    public function index()
    {
        $request = request();

        // Set up our base path. 
        $base_path = Str::substr($request->getBasePath(), 1);
        if (!empty($base_path)) {
            $base_path .= '/';
        }

        $telescopeVariable =  Telescope::scriptVariables();
        $telescopeVariable['path'] = $base_path.'telescope';
        //dd(Telescope::scriptVariables(),$base_path);
        return view('telescope::layout', [
            'cssFile' => Telescope::$useDarkTheme ? 'app-dark.css' : 'app.css',
            'telescopeScriptVariables' => $telescopeVariable ,
        ]);
    }
}