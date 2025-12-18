<?php

namespace App\Controller\API\Order;

use App\Dto\Request\Order\CreateDoctorOrderDto;
use App\Services\Order\CreateOrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class CreateOrderController extends AbstractController
{
    public function __construct(
        private readonly CreateOrderService $createOrderService
    )
    {
    }

    #[Route('/api/order/create', name: 'api_order_create_order', methods: ['POST', 'OPTIONS'])]
    public function index(#[MapRequestPayload] CreateDoctorOrderDto $dto): JsonResponse
    {
        try {
            $result = $this->createOrderService->createOrder($dto);
            return new JsonResponse($result);
        } catch (\Exception $e) {
            return new JsonResponse($e->getMessage());
        }

    }
}
