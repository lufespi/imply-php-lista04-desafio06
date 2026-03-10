<?php

namespace App\Services;

use App\Domain\User\UserRepositoryInterface;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function register(array $data): array
    {
        $userData = $this->userRepository->create($data);
        
        $token = $this->userRepository->createAuthToken($userData->id);
        
        return [
            'user' => $userData,
            'token' => $token,
        ];
    }

    public function login(string $email, string $password): array
    {
        if (!$this->userRepository->verifyCredentials($email, $password)) {
            throw ValidationException::withMessages([
                'email' => ['As credenciais fornecidas estão incorretas.'],
            ]);
        }

        $token = $this->userRepository->getAuthTokenForCredentials($email);
        
        $userData = $this->userRepository->findByEmail($email);

        return [
            'user' => $userData,
            'token' => $token,
        ];
    }

    public function logout(string $user_id): void
    {
        $this->userRepository->revokeCurrentToken($user_id);
    }
}
