<?php
// src/Form/DataTransformer/ScheduleDataTransformer.php

namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;

class ScheduleDataTransformer implements DataTransformerInterface
{
    public function transform($value): array
    {
        if (null === $value || '' === $value) {
            return ['schedule' => []];
        }

        $schedule = json_decode($value, true);

        return ['schedule' => $schedule ?? []];
    }

    public function reverseTransform($value): string
    {
        if (!isset($value['schedule']) || empty($value['schedule'])) {
            return '[]';
        }

        return json_encode($value['schedule'], JSON_UNESCAPED_UNICODE);
    }
}
