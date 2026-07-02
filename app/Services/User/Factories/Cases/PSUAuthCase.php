<?php

namespace App\Services\User\Factories\Cases;

use App\Core\v5\Contract\Features\ICaseFactory;
use App\Core\v5\Lib\Process\Plugins\Factory\BaseCaseFactory;
use App\Services\User\Factories\LdapLoginFactory;
use App\Services\User\Factories\SyncUserDatabase;

class PSUAuthCase extends BaseCaseFactory implements ICaseFactory
{
    public function factories(): array
    {
        return [
            new LdapLoginFactory,
            new SyncUserDatabase,
        ];
    }
}
