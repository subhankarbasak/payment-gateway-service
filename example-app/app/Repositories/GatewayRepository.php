<?php

// app/Repositories/GatewayRepository.php
namespace App\Repositories;

use App\Models\Gateway;
use App\Repositories\Contracts\GatewayRepositoryInterface;

class GatewayRepository implements GatewayRepositoryInterface
{
    public function getActiveGateways(): array
    {
        return Gateway::where('is_active', true)->pluck('config', 'name')->toArray();
    }

    public function findByName(string $name): ?Gateway
    {
        return Gateway::where('name', $name)->firstOrFail();
    }
}