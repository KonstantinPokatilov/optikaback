<?php

namespace App\Repository;

use App\Entity\Store;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Store>
 */
class StoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Store::class);
    }


    /**
     * @param string $cityCode
     * @return list{Store}
     */
    public function getByCityCode(string $cityCode): array
    {
        return $this->createQueryBuilder('s')
            ->join('s.city', 'c')
            ->andWhere('c.code = :code')
            ->setParameter('code', $cityCode)
            ->getQuery()
            ->getResult();
    }
}
