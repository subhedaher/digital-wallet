<?php

namespace App\Services\Implementations;

use App\DTOs\AuthUserResponseDTO;
use App\DTOs\LoginUserDTO;
use App\DTOs\RegisterUserDTO;
use App\Models\User;
use App\Repositories\UnitOfWork\UnitOfWorkInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class AuthService
{
    public function __construct(private UnitOfWorkInterface $unitOfWork) {}

    public function register(RegisterUserDTO $dto): AuthUserResponseDTO
    {
        $passworHash = Hash::make($dto->password);

        $this->unitOfWork->beginTransaction();

        try {
            $user = $this->unitOfWork->users()->create([
                'name' => $dto->name,
                'email' => $dto->email,
                'phone' => $dto->phone,
                'password' => $passworHash,
            ]);

            $user->wallet()->create();

            $this->unitOfWork->commit();
        } catch (\Throwable $e) {
            $this->unitOfWork->rollback();
            throw new InvalidArgumentException($e->getMessage());
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return new AuthUserResponseDTO(
            token: $token,
            user: $user
        );
    }

    public function login(LoginUserDTO $dto): AuthUserResponseDTO
    {
        $user = $this->unitOfWork->users()->findByEmailOrPhone($dto->emailOrPhone);

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw new AuthenticationException('The provided credentials are incorrect.');
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth-token')->plainTextToken;

        return new AuthUserResponseDTO(
            user: $user,
            token: $token
        );
    }

    public function resendVerificationEmail(User $user)
    {
        if ($user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => ['This email has already been verified.'],
            ]);
        }

        $user->sendEmailVerificationNotification();
    }

    public function verifyEmail(int $id, string $hash): bool
    {
        $user = $this->unitOfWork->users()->findById($id);

        if (! hash_equals($hash, sha1($user->getEmailForVerification()))) {
            throw new InvalidArgumentException('Invalid verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $user->markEmailAsVerified();

        return true;
    }
}
