<?php

namespace App\Services;

class GeneralCleaning extends CleaningPackage
{
    public function __construct()
    {
        parent::__construct(
            'General Cleaning',
            15000,
            50000
        );
    }
}