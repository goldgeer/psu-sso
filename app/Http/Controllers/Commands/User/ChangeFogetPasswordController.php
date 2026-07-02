<?php

namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Services\User\Usecase\ChangeForgotPasswordUsecase;
use Illuminate\Http\Request;

class ChangeFogetPasswordController extends Controller
{
    public function __invoke(Request $request)
    {
        $usecase = new ChangeForgotPasswordUsecase(new UserRepository);
        return new ResponseTransformer($usecase->process($request));
    }
}
