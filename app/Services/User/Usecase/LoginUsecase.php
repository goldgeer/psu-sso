<?php

namespace App\Services\User\Usecase;

use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Util\CaseFactoryProcess;
use App\Core\v5\Lib\Process\Plugins\Util\ValidateProcess;
use App\Core\v5\Util\Usecase\BaseUsecase;
use App\Services\User\Factories\Cases\AppAuthCase;
use App\Services\User\Factories\Cases\PSUAuthCase;
use App\Services\User\Factories\LdapLoginFactory;
use App\Services\User\Factories\SyncUserDatabase;
use App\Services\User\Factories\UserProfileFactory;

class LoginUsecase extends BaseUsecase
{
    protected function factories(): array
    {
        return [
            new ToArrayProcess,
            new ValidateProcess([
                'email' => 'required',
                'password' => 'required',
            ]),
            new LdapLoginFactory(),
            new SyncUserDatabase,
            // new CaseFactoryProcess(
            //     new PSUAuthCase(
            //         fn($context) => stripos($context['email'], 'psu.ac.th.com') !== false
            //     ),
            //     new AppAuthCase(
            //         fn($context) => true
            //     ),
            // ),
            new UserProfileFactory,
        ];
    }
}
