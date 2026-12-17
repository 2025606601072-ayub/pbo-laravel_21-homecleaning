<?php

namespace App\Services;

interface AreaPricingInterface
{
    public function calculatePrice(float $area, int $cleaners): float;
}