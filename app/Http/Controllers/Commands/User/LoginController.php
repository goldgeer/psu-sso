<?php
namespace App\Http\Controllers\Commands\User;

use App\Core\v5\Util\Response\ResponseTransformer;
use App\Http\Controllers\Controller;
use App\Services\User\Usecase\LoginUsecase;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        $usecase = new LoginUsecase;
        $user = $usecase->process($request);
        return new ResponseTransformer($user);
    }
}
