<?php

namespace App\Services\Doctors;

class DoctorsFilterService
{
    public function __construct(
        private readonly DoctorsService $doctorsService
    )
    {
    }

    public function processFiltration(array $filters)
    {
        dd($filters);
    }
}
