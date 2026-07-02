<?php

namespace App\Core\v5\Lib\Process\Plugins\Event;

use App\Models\User;

class EventRecorderProcess
{
    protected User $user;
    protected string $title;
    protected string $description;

    public function __construct(User $user, string $title, ?string $description = null)
    {
        $this->user = $user;
        $this->title = $title;
        $this->description = $description ?? $title;
    }

    public function process($context)
    {
        $context->events()->create([
            'title' => $this->title,
            'description' => $this->description,
            'owner_id' => $this->user->id,
        ]);
        return $context;
    }
}
