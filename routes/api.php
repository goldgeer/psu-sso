<?php

use App\Http\Controllers\Commands\User\ChangeFogetPasswordController;
use App\Http\Controllers\Commands\User\ChangePasswordController;
use App\Http\Controllers\Commands\User\CreateUserController;
use App\Http\Controllers\Commands\User\LoginController;
use App\Http\Controllers\Commands\User\LogoutController;
use App\Http\Controllers\Commands\User\ResetUserPasswordController;
use App\Http\Controllers\Commands\User\UpdateUserController;
use App\Http\Controllers\QQController;
use App\Http\Controllers\Queries\User\UserProfileController;
use App\Http\Controllers\SSOTokenController;
use App\Http\Middleware\LargeFileUploadMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::prefix('command')->group(function () {
        Route::prefix('public')->group(function () {
            Route::prefix('user')->group(function () {
                Route::post('create', CreateUserController::class);
                Route::post('login', LoginController::class);
                Route::post('reset', ResetUserPasswordController::class);
                Route::post('change', ChangeFogetPasswordController::class);
                
            });
        });
        Route::prefix('auth')->middleware(['auth:api'])->group(function () {
            Route::prefix('user')->group(function () {
                Route::post('update', UpdateUserController::class)->middleware(LargeFileUploadMiddleware::class);
                Route::post('logout', LogoutController::class);
                Route::post('change-password', ChangePasswordController::class);
            });
        });
    });
    Route::prefix('query')->group(function () {
        Route::prefix('auth')->middleware(['auth:api'])->group(function () {
            Route::prefix('user')->group(function () {
                Route::get('get', UserProfileController::class);
            });
        });
    });
});

Route::post('application/sso', SSOTokenController::class);


Route::any('echo',function(Request $request){
    return response()->json([
        'data'=> $request->all()
    ]);
});
