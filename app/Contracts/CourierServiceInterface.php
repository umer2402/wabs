<?php

namespace App\Contracts;

interface CourierServiceInterface
{
    public function createShipment(array $payload): array;

    public function trackShipment(string $trackingNumber): array;

    public function cancelShipment(string $trackingNumber): array;
}
