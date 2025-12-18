<?php

namespace App\Services\Order;

use App\Dto\Request\Order\CreateDoctorOrderDto;
use App\Entity\Client;
use App\Entity\Order;
use App\Factory\Client\ClientFactory;
use App\Factory\Order\OrderFactory;
use App\Repository\ClientRepository;
use App\Repository\DoctorsRepository;
use App\Repository\OrderRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

class CreateOrderService
{
    public function __construct(
        private readonly ClientRepository       $userRepository,
        private readonly ClientFactory          $clientFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly OrderFactory           $orderFactory,
        private readonly DoctorsRepository      $doctorsRepository
    )
    {
    }

    /**
     * @param CreateDoctorOrderDto $dto
     * @return array|true[]
     */
    public function createOrder(CreateDoctorOrderDto $dto): array
    {
        $client = $this->userRepository->getByPhone($dto->phone);

        if (!$client) {
            $client = $this->clientFactory->create(
                $dto->firstName,
                $dto->secondName,
                $dto->surname,
                $dto->phone,
                $dto->email
            );
            $this->entityManager->persist($client);
        }

        if (!$client) {
            return [
                'success' => false,
                'error' => 'Не удалось получить клиента'
            ];
        }

        $dateTime = \DateTimeImmutable::createFromFormat(
            'd.m.Y H:i',
            $dto->date . ' ' . $dto->time
        );

        $doctor = $this->doctorsRepository->findById($dto->doctor);

        $order = $this->orderFactory->create(
            $client,
            $doctor,
            $dateTime
        );

        if (!$order) {
            return [
                'success' => false,
                'error' => 'Не удалось создать заказ'
            ];
        }

        $this->entityManager->persist($order);
        $this->entityManager->flush();

        return [
            'success' => true,
        ];
    }
}
