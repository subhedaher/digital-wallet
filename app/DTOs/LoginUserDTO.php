<?php

namespace App\DTOs;

use App\Http\Requests\LoginUserRequest;

class LoginUserDTO
{
    public function __construct(
        public string $emailOrPhone,
        public string $password,
    ) {}

    public static function fromRequest(LoginUserRequest $request): self
    {
        return new self(
            $request->emailOrPhone,
            $request->password,
        );
    }
}
