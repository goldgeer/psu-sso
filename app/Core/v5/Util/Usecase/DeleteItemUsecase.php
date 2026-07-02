<?php

namespace App\Core\v5\Util\Usecase;

use App\Core\v5\Contract\Features\IdentifyFeature;
use App\Core\v5\Lib\Process\Plugins\Arrays\DependencyBuilder;
use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Model\DeleteModelProcess;
use App\Core\v5\Lib\Process\Plugins\Util\SmartFactoryProcess;
use App\Core\v5\Lib\Process\Plugins\Util\ValidateProcess;
use App\Core\v5\Util\DTO\SmartContext;
use App\Core\v5\Util\Usecase\SmartUsecase;

class DeleteItemUsecase extends SmartUsecase
{
    protected IdentifyFeature $repository;
    protected array $fields;
    protected array $rules;

    public function __construct(
        IdentifyFeature $repository,
        array $rules = [],
        array $fields = [
            'name',
        ]
    ) {
        $this->repository = $repository;
        $this->fields = $fields;
        $this->rules = $rules;
    }

    protected function factories(): array
    {
        return [
            new ToArrayProcess,
            new ValidateProcess([
                'id' => 'required',
            ]),
            new DependencyBuilder([
                'id' => $this->repository
            ]),
            new SmartFactoryProcess(
                fn(SmartContext $factoryContext) => $factoryContext->read('id'),
                fn(SmartContext $factoryContext) => [
                    ...$this->rules,
                    new DeleteModelProcess
                ],
            )
        ];
    }
}
