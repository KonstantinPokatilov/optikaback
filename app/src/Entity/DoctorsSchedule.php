<?php

namespace App\Entity;

use App\Repository\DoctorsScheduleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DoctorsScheduleRepository::class)]
class DoctorsSchedule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Store::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Store $store = null;

    #[ORM\ManyToOne(targetEntity: Doctors::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Doctors $doctor = null;

    #[ORM\Column]
    private ?bool $selected = null;

    #[ORM\Column(length: 2000)]
    private ?string $schedule = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isSelected(): ?bool
    {
        return $this->selected;
    }

    public function setSelected(bool $selected): static
    {
        $this->selected = $selected;

        return $this;
    }

    public function getSchedule(): ?string
    {
        return $this->schedule;
    }

    public function setSchedule(string $schedule): static
    {
        $this->schedule = $schedule;

        return $this;
    }

    /**
     * @return Store|null
     */
    public function getStore(): ?Store
    {
        return $this->store;
    }

    /**
     * @param Store|null $store
     */
    public function setStore(?Store $store): void
    {
        $this->store = $store;
    }

    /**
     * @return Doctors|null
     */
    public function getDoctor(): ?Doctors
    {
        return $this->doctor;
    }

    /**
     * @param Doctors|null $doctor
     */
    public function setDoctor(?Doctors $doctor): void
    {
        $this->doctor = $doctor;
    }
}
