<?php

namespace App\Services\Doctors;

use App\Entity\DoctorsSchedule;
use App\Repository\DoctorsRepository;
use App\Repository\DoctorsScheduleRepository;

class DoctorsService
{
    public function __construct(
        private readonly DoctorsRepository         $doctorsRepository,
        private readonly DoctorsScheduleRepository $doctorsScheduleRepository
    )
    {
    }

    public function getDoctorsAndSchedule(): array
    {
        /**@var list{DoctorsSchedule} $schedule*/
        $schedule = $this->doctorsScheduleRepository->getSchedule();

        $result = [];

        /**@var DoctorsSchedule $item*/
        foreach ($schedule as $item) {

            $doctorId = $item->getDoctor()->getId();

            if (isset($result[$doctorId])) {
                if ($item->isSelected()) {
                    $result[$doctorId]['schedule'][] = [
                        'address' => $item->getStore()->getAddress(),
                        'description_address' => $item->getStore()->getDescription(),
                        'selected' => $item->isSelected(),
                        'schedule_work' => json_decode($item->getSchedule(), true),
                    ];
                }
            } else {
                $result[$doctorId] = [
                    'id' => $item->getDoctor()->getId(),
                    'name' => $item->getDoctor()->getName(),
                    'area' => $item->getDoctor()->getArea(),
                    'experience' => $item->getDoctor()->getExperience(),
                    'img_link' => '/uploads/doctors/'.$item->getDoctor()->getPhoto(),
                    'rating' => $item->getDoctor()->getRating(),
                    'reviews' => $item->getDoctor()->getReviews(),
                ];

                if ($item->isSelected()) {
                    $result[$doctorId]['schedule'][] = [
                        'address' => $item->getStore()->getAddress(),
                        'description_address' => $item->getStore()->getDescription(),
                        'selected' => $item->isSelected(),
                        'schedule_work' => json_decode($item->getSchedule(), true),
                    ];
                }
            }
        }

        return $result;
    }
}
