<?php

namespace App\Http\Controllers\Queries\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function __invoke(Request $request)
    {
        return new ResponseTransformer($request->user());
    }
}
