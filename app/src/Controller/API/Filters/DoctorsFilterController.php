<?php

namespace App\Controller\API\Filters;

use App\Services\Doctors\DoctorsFilterService;
use App\Services\Doctors\DoctorsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class DoctorsFilterController extends AbstractController
{
    public function __construct(
        private readonly DoctorsService       $doctorsService,
        private readonly DoctorsFilterService $doctorsFilterService
    )
    {
    }

    #[Route('/api/doctors/filters/filter-doctors', name: 'api_filter_doctors', methods: ['POST'])]
    public function index(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse();
        }

        $returnData = $this->doctorsFilterService->processFiltration($data);

        return new JsonResponse(123123);
    }
}
