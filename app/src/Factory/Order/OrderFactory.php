<?php

namespace App\Factory\Order;

use App\Entity\Client;
use App\Entity\Doctors;
use App\Entity\Order;

class OrderFactory
{
    public function create(
        Client $user,
        Doctors $doctor,
        $dateTime
    )
    {
        $order = new Order();
        $order->setDoctor($doctor);
        $order->setClient($user);
        $order->setTime($dateTime);
        $order->setDate($dateTime);
        $order->setCreatedAt(new \DateTimeImmutable());

        return $order;
    }
}
