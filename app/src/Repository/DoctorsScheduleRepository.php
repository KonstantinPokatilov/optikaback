<?php

namespace App\Repository;

use App\Entity\DoctorsSchedule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DoctorsSchedule>
 */
class DoctorsScheduleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DoctorsSchedule::class);
    }

    /**
     * @return list{DoctorsSchedule}
     */
    public function getSchedule(): array
    {
        return $this->createQueryBuilder('s')
            ->getQuery()
            ->getResult();
    }
}
