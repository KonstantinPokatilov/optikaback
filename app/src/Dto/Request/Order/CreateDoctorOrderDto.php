<?php

namespace App\Dto\Request\Order;

use App\Dto\Request\Trait\UserPhoneTrait;
use Symfony\Component\Validator\Constraints as Assert;

class CreateDoctorOrderDto
{
    use UserPhoneTrait;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $date;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $time;

    #[Assert\NotBlank]
    public int $doctor;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $firstName;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $secondName;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $surname;

    #[Assert\Email]
    public ?string $email = null;
}
