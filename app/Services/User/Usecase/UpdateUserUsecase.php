<?php

namespace App\Services\User\Usecase;

use App\Core\v5\Lib\Process\Plugins\Arrays\ArrayFilterOnlyProcess;
use App\Core\v5\Lib\Process\Plugins\Arrays\ToArrayProcess;
use App\Core\v5\Lib\Process\Plugins\Model\UpdateModelProcess;
use App\Core\v5\Lib\Process\Plugins\Request\SingleUploadRequestProcess;
use App\Core\v5\Lib\Process\Plugins\Util\FactoryProcess;
use App\Core\v5\Util\Usecase\BaseUsecase;
use App\Models\User;

class UpdateUserUsecase extends BaseUsecase
{
    protected User $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }
    protected function factories(): array
    {
        return [
            new SingleUploadRequestProcess('profile', 'user_profile'),
            new ToArrayProcess,
            new ArrayFilterOnlyProcess([
                "title",
                "first_name",
                "last_name",
                "profile",
                "phone",
            ]),

            new FactoryProcess(
                fn(array $data) => $this->user,
                fn(array $data) => [
                    new UpdateModelProcess($data),
                ],
            ),
        ];
    }
}
