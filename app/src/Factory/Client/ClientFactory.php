<?php

namespace App\Factory\Client;

use App\Entity\Client;

class ClientFactory
{
    public function create(
        string $firstName,
        string $secondName,
        string $surname,
        string $phone,
        ?string $email,
    )
    {
        $client = new Client();
        $client->setEmail($email);
        $client->setPhone($phone);
        $client->setFirstName($firstName);
        $client->setSecondName($secondName);
        $client->setSurname($surname);

        return $client;
    }
}
