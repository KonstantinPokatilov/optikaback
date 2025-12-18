<?php

namespace App\DataFixtures;

use App\Entity\Cities;
use App\Entity\Store;
use App\Entity\User;
use App\Security\SecurityRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $city = $this->createCity();
        $manager->persist($city);

        $store = $this->getStore($city);
        $manager->persist($store);


        foreach ($this->users() as $user) {
            $manager->persist($user);
        }

        $manager->flush();

    }

    private function getStore(Cities $city): Store
    {
        $store = new Store();
        $store->setAddress('Океанский пр-т, 140');
        $store->setDescription('ост. Фабрика Заря');
        $store->setCity($city);
        $store->setPhone('+79999999999');
        $store->setLatitude('43.132802');
        $store->setLongitude('131.909227');

        return $store;
    }

    private function createCity(): Cities
    {
        $city = new Cities();
        $city->setName('Владивосток');
        $city->setCode('VLC');
        $city->setColor('qwe');

        return $city;
    }

    private function users(): iterable
    {
        $users = [
            'kotyara9494@list.ru' => [SecurityRole::ROLE_ADMIN->value],
        ];

        foreach ($users as $name => $roles) {
            $user = new User();
            $user->setEmail($name);
            $user->setPassword($this->passwordHasher->hashPassword($user, $name));
            $user->setRoles($roles);

            yield $user;
        }
    }
}
