<?php

namespace App\Repository;

use App\Entity\Client;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    /**
     * @param string $email
     * @return Client|null
     */
    public function getByEmail(string $email): ?Client
    {
        return $this->findOneBy(
            [
                'email' => $email
            ]
        );
    }

    /**
     * @param string $email
     * @return Client|null
     */
    public function getByPhone(string $phone): ?Client
    {
        return $this->findOneBy(
            [
                'phone' => $phone
            ]
        );
    }
}
