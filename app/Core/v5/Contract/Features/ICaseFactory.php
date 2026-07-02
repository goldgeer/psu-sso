<?php

namespace App\Core\v5\Contract\Features;

interface ICaseFactory
{
    public function verify($data): bool;
    public function factories(): array;
}
