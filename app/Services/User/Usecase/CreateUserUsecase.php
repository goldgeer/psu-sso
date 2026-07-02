<?php

namespace App\Services\User\Usecase;

use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Model\CreateModelProcess;
use App\Core\v5\Lib\Process\Plugins\Request\SingleUploadRequestProcess;
use App\Core\v5\Lib\Process\Plugins\Util\CallableProcess;
use App\Core\v5\Lib\Process\Plugins\Util\ValidateProcess;
use App\Core\v5\Util\DTO\SmartModelDTO;
use App\Core\v5\Util\Usecase\BaseUsecase;
use App\Repositories\UserRepository;

class CreateUserUsecase extends BaseUsecase
{
    protected function factories(): array
    {
        return [
            new SingleUploadRequestProcess('profile','user_profile'),
            new ToArrayProcess,
            new ValidateProcess([
                'email' => 'required',
                'password' => 'required',
                'title' => 'required',
                'first_name' => 'required',
                'last_name' => 'required',
                'phone' => 'required',
            ]),
            new CallableProcess(fn(array $data) => new SmartModelDTO($data)),
            new CreateModelProcess(new UserRepository),
        ];
    }
}

// /data/jobs/slipx/public/storage
// /data/jobs/slipx/storage/app/storage
