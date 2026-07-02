<?php

namespace App\Services\User\Usecase;

use App\Core\v5\Contract\Features\IdentifyFeature;
use App\Core\v5\Lib\Process\Plugins\Arrays\DependencyBuilder;
use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Mail\SendMailProcess;
use App\Core\v5\Lib\Process\Plugins\Util\DDProcess;
use App\Core\v5\Lib\Process\Plugins\Util\SmartFactoryProcess;
use App\Core\v5\Lib\Process\Plugins\Util\ValidateProcess;
use App\Core\v5\Util\DTO\SmartContext;
use App\Core\v5\Util\Usecase\SmartUsecase;
use App\Mail\ResetUserPasswordMail;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\User\Factories\GenerateUserResetPasswordFactory;

class ResetUserPasswordUsecase extends SmartUsecase
{
    protected UserRepository $repository;
    protected array $rules;

    public function __construct(
        UserRepository $repository,
        array $rules = []
    ) {
        $this->repository = $repository;
        $this->rules = $rules;
    }

    protected function factories(): array
    {
        return [
            new ToArrayProcess,
            new ValidateProcess([
                'email' => 'required',
            ]),
            new DependencyBuilder([
                'email' => fn(string $email) => $this->repository->email($email)
            ]),
            new SmartFactoryProcess(
                fn(SmartContext $factoryContext) => $factoryContext->read('email'),
                fn(SmartContext $factoryContext) => [
                    ...$this->rules,
                    new GenerateUserResetPasswordFactory,
                    //new DDProcess(),
                    new SendMailProcess(
                        fn(User $user)=> $user,
                        fn(User $user)=> new ResetUserPasswordMail($user)
                    ),
                ],
            )
        ];
    }
}
