<?php

namespace App\Http\Controllers;

use App\DTOs\LoginUserDTO;
use App\DTOs\RegisterUserDTO;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Services\Implementations\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterUserRequest $request)
    {
        $dto = RegisterUserDTO::fromRequest($request);

        $result = $this->authService->register($dto);

        return $this->success(data: [
            'token' => $result->token,
            'user' => new UserResource($result->user),
        ], message: 'User registered successfully');
    }

    public function login(LoginUserRequest $request)
    {
        $dto = LoginUserDTO::fromRequest($request);

        $result = $this->authService->login($dto);

        return $this->success(data: [
            'token' => $result->token,
            'user' => new UserResource($result->user),
        ], message: 'User login successfully');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(message: 'User logout successfully');
    }

    public function resendVerificationEmail(Request $request)
    {
        $this->authService->resendVerificationEmail($request->user());

        return $this->success(message: 'Verification email sent successfully.');
    }

    public function verify($id, $hash)
    {
        $status = $this->authService->verifyEmail($id, $hash);

        if ($status) {
            return $this->success(message: 'Email verified successfully.');
        }

        return $this->success(message: 'Email already verified.');
    }
}
