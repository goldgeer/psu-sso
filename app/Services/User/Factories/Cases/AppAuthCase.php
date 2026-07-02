<?php

namespace App\Services\User\Factories\Cases;

use App\Core\v5\Contract\Features\ICaseFactory;
use App\Core\v5\Lib\Process\Plugins\Factory\BaseCaseFactory;
use App\Services\User\Factories\LoginFactory;

class AppAuthCase extends BaseCaseFactory implements ICaseFactory
{
    public function factories(): array
    {
        return [
            new LoginFactory,
        ];
    }
}
