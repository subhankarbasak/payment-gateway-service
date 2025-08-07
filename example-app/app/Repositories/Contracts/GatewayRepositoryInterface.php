<?php

// app/Repositories/Contracts/GatewayRepositoryInterface.php
namespace App\Repositories\Contracts;

use App\Models\Gateway;

interface GatewayRepositoryInterface
{
    public function getActiveGateways(): array;
    public function findByName(string $name): ?Gateway;
}