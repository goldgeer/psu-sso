<?php

namespace App\Repositories;

use App\Core\v5\Contract\Features\ICreatorFeature;
use App\Core\v5\Repository\DatabaseRepository;
use App\Core\v5\Repository\Plugins\BaseCreate;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserRepository extends DatabaseRepository implements ICreatorFeature
{
    use BaseCreate;
    public function builder(): Builder
    {
        return User::query();
    }

    public function email(string $email)
    {
        return $this->builder()->where('email', $email)->firstOrFail();
    }

    public function findByEmailKey(string $email, string $key)
    {
        return $this->builder()->where('email', $email)->where('reset_password', $key)->firstOrFail();
    }
}
