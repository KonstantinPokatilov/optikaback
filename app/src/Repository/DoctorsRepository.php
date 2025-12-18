<?php

namespace App\Repository;

use App\Entity\Doctors;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use PhpParser\Comment\Doc;

/**
 * @extends ServiceEntityRepository<Doctors>
 */
class DoctorsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Doctors::class);
    }

    public function getDoctors()
    {
        return $this->createQueryBuilder('d')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int $doctorId
     * @return Doctors|null
     */
    public function findById(int $doctorId): ?Doctors
    {
        return $this->findOneBy(
            [
                'id' => $doctorId
            ]
        );
    }
}
