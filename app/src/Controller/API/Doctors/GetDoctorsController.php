<?php

namespace App\Controller\API\Doctors;

use App\Services\Doctors\DoctorsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class GetDoctorsController extends AbstractController
{
    public function __construct(
        private readonly DoctorsService $doctorsService
    )
    {
    }

    #[Route('/api/doctors/get-doctors', name: 'api_doctors_get_doctors')]
    public function index(): JsonResponse
    {
        return new JsonResponse($this->doctorsService->getDoctorsAndSchedule());
    }
}
