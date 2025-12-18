<?php
namespace App\Services\Store;

use App\Entity\Store;
use App\Repository\StoreRepository;
use Doctrine\ORM\EntityManagerInterface;

class StoreService
{
    private const CITY = 'VLC';

    public function __construct(
        private readonly StoreRepository $storeRepository,
    )
    {
    }

    public function getStoreByCity(): array
    {
        $cityCode = self::CITY;

        $stores = $this->storeRepository->getByCityCode($cityCode);

        $result = [];

        /**@var Store $store*/
        foreach ($stores as $store) {
            $result[] = [
                'id' => $store->getId(),
                'address' => $store->getAddress(),
                'description' => $store->getDescription(),
                'city' => $store->getCity()->getName(),
                'city_code' => $store->getCity()->getCode(),
                'img_link' => $store->getImgLink(),
                'img_link_full' => $store->getImgLink(),
                'phone' => $store->getPhone(),
                'schedule' => json_decode($store->getSchedule(), true),
                'longitude' => $store->getLongitude(),
                'latitude' => $store->getLatitude()
            ];
        }

        return $result;
    }
}
