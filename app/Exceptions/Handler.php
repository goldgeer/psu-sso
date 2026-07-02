<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (ValidationException $e) {
            return response()->json([
                'errors' => collect($e->errors())->undot()->toArray(),
                'code' => 400,
                'status' => false,
            ]);
        });
        $this->renderable(function (AuthenticationException $e) {
            return response()->json([
                'errors' => $e->getMessage(),
                'code' => 401,
                'status' => false,
            ], 401);
        });
        $this->renderable(function (ApplicationLogicException $e) {
            return response()->json([
                'errors' => $e->getMessage(),
                'code' => 500,
                'status' => false,
            ]);
        });
        $this->renderable(function (Throwable $e) {
            return response()->json([
                'errors' => (env('APP_DEBUG') == true) ? $e->getMessage() : 'Some think wrong',
                'code' => 500,
                'status' => false,
            ]);
        });
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
