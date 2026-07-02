<?php

namespace App\Services\Application\Factory;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class ApplicationLogFactory
{
    protected string $action;
    public function __construct(string $action)
    {
        $this->action = $action;
    }
    public function process($context)
    {
        $user = Auth::user();
        $userInfo = $user->first_name . '  ' . $user->last_name;
        Log::create([
            'model' => get_class($context),
            'action' => $this->action,
            'data' => $context->toArray(),
            'user_info' => $userInfo,
            'user_id' => $user->id,
        ]);
        return $context;
    }
}
