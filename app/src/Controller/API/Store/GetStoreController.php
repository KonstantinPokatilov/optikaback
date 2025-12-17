<?php

namespace App\Controller\API\Store;

use App\Services\Store\StoreService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class GetStoreController extends AbstractController
{
    public function __construct(
        private readonly StoreService $storeService,
    )
    {
    }

    #[Route('/api/store/get', name: 'api_store_get_store')]
    public function index(): JsonResponse
    {
        return new JsonResponse($this->storeService->getStoreByCity());
    }
}
