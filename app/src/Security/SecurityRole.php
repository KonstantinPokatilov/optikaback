<?php

namespace App\Security;

enum SecurityRole: string
{
    case ROLE_DOCTOR = 'ROLE_DOCTOR';
    case ROLE_ADMIN = 'ROLE_ADMIN';
}
