<?php

namespace App\DTOs;

use App\Models\User;

class AuthUserResponseDTO
{
    public function __construct(
        public string $token,
        public User $user,
    ) {}
}
