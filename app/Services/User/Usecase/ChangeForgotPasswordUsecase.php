<?php

namespace App\Services\User\Usecase;

use App\Core\v5\Contract\Features\IdentifyFeature;
use App\Core\v5\Lib\Process\Plugins\Arrays\DependencyBuilder;
use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Model\UpdateModelProcess;
use App\Core\v5\Lib\Process\Plugins\Util\DDProcess;
use App\Core\v5\Lib\Process\Plugins\Util\SmartFactoryProcess;
use App\Core\v5\Lib\Process\Plugins\Util\ValidateProcess;
use App\Core\v5\Util\DTO\SmartContext;
use App\Core\v5\Util\Usecase\SmartUsecase;
use App\Repositories\UserRepository;

class ChangeForgotPasswordUsecase extends SmartUsecase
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
                'key' => 'required',
                'password' => 'required',
            ]),
            new DependencyBuilder([
                'user' => fn(array $data) => $this->repository->findByEmailKey($data['email'], $data['key'])
            ]),
            new SmartFactoryProcess(
                fn(SmartContext $factoryContext) => $factoryContext->read('user'),
                fn(SmartContext $factoryContext) => [
                    ...$this->rules,
                    new UpdateModelProcess($factoryContext->only(['password']))
                ],
            )
        ];
    }
}
