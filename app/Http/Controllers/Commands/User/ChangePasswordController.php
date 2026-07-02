<?php

namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordRequest;

class ChangePasswordController extends Controller
{
    public function __invoke(PasswordRequest $request)
    {
        $user = $request->user();
        $user->password = $request->password;
        $user->save();
        return new ResponseTransformer($user);
    }
}
