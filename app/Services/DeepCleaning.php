<?php

namespace App\Services;

class DeepCleaning extends CleaningPackage
{
    public function __construct()
    {
        parent::__construct(
            'Deep Cleaning',
            25000,
            75000
        );
    }
}