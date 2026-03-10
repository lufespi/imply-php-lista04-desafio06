<?php

namespace App\Services;

use App\Domain\User\UserData;
use App\Infrastructure\Eloquent\EloquentUserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private EloquentUserRepository $userRepository
    ) {}

    public function register(array $data): array
    {
        $user_data = $this->userRepository->create($data);

        $user_model = $this->userRepository->getModelById($user_data->id);
        $token = $user_model->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user_data,
            'token' => $token,
        ];
    }

    public function login(string $email, string $password): array
    {
        $user_model = $this->userRepository->getModelByEmail($email);

        if (!$user_model || !Hash::check($password, $user_model->password)) {
            throw ValidationException::withMessages([
                'email' => ['As credenciais informadas estão incorretas.'],
            ]);
        }

        $token = $user_model->createToken('auth-token')->plainTextToken;

        $user_data = $this->userRepository->findByEmail($email);

        return [
            'user' => $user_data,
            'token' => $token,
        ];
    }

    public function logout(string $user_id): void
    {
        $user_model = $this->userRepository->getModelById($user_id);
        if ($user_model) {
            $user_model->currentAccessToken()->delete();
        }
    }
}
