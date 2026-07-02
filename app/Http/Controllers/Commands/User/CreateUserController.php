<?php

namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\User\Usecase\CreateUserUsecase;

class CreateUserController extends Controller
{
    public function __invoke(LoginRequest $request)
    {
        $usecase = new CreateUserUsecase;
        return new ResponseTransformer($usecase->process($request));
    }
}
