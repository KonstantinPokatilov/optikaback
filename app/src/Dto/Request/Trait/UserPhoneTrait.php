<?php

namespace App\Dto\Request\Trait;

use Symfony\Component\Validator\Constraints as Assert;

trait UserPhoneTrait
{
    #[Assert\NotBlank(message: 'Некорректный формат номера телефона')]
    public string $phone;

    #[Assert\Callback]
    public function normalizePhone(): void
    {
        $phone = preg_replace('/\D/', '', $this->phone);

        if (!$phone) {
            $this->phone = '';
            return;
        }

        $check_phone = '';

        if ($phone[0] == 8 && strlen((string) $phone) == 11) {
            $check_phone = '7' . substr((string) $phone, 1);
        } elseif ($phone[0] == 7 && strlen((string) $phone) == 11) {
            $check_phone = $phone;
        } elseif ($phone[0] == 9 && strlen((string) $phone) == 10) {
            $check_phone = '7' . $phone;
        }

        $this->phone = str_replace(['(', ')', '-', '+', ' '], '', $check_phone);
    }
}
