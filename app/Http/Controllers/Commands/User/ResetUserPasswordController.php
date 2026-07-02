<?php

namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Services\User\Usecase\ResetUserPasswordUsecase;
use Illuminate\Http\Request;

class ResetUserPasswordController extends Controller
{
    public function __invoke(Request $request)
    {
        $usecase = new ResetUserPasswordUsecase(new UserRepository);
        return new ResponseTransformer($usecase->process($request));
    }
}
