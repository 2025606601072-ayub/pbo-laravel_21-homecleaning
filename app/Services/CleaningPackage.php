<?php

namespace App\Services;

abstract class CleaningPackage implements AreaPricingInterface
{
    protected string $packageName;
    protected float $pricePerMeter;
    protected float $cleanerFee;

    public function __construct(
        string $packageName,
        float $pricePerMeter,
        float $cleanerFee
    ) {
        $this->packageName = $packageName;
        $this->pricePerMeter = $pricePerMeter;
        $this->cleanerFee = $cleanerFee;
    }

    public function getPackageName(): string
    {
        return $this->packageName;
    }

    public function calculatePrice(float $area, int $cleaners): float
    {
        return ($area * $this->pricePerMeter)
            + ($cleaners * $this->cleanerFee);
    }
}