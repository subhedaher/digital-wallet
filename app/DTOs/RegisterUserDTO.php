<?php

namespace App\DTOs;

use App\Http\Requests\RegisterUserRequest;

class RegisterUserDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $phone,
    ) {}

    public static function fromRequest(RegisterUserRequest $request): self
    {
        return new self(
            $request->name,
            $request->email,
            $request->password,
            $request->phone,
        );
    }
}
