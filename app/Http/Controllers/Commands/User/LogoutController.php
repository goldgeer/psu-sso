<?php

namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->user()->token()->revoke();
        return new ResponseTransformer([]);
    }
}
