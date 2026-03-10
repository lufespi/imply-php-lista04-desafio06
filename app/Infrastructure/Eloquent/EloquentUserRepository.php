<?php

namespace App\Infrastructure\Eloquent;

use App\Domain\User\UserData;
use App\Domain\User\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function create(array $data): UserData
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user = User::create($data);

        return $this->modelToData($user);
    }

    public function findById(string $id): ?UserData
    {
        $user = User::find($id);

        return $user ? $this->modelToData($user) : null;
    }

    public function findByEmail(string $email): ?UserData
    {
        $user = User::where('email', $email)->first();

        return $user ? $this->modelToData($user) : null;
    }

    public function update(string $user_id, array $data): UserData
    {
        $user = User::findOrFail($user_id);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return $this->modelToData($user->fresh());
    }

    public function delete(string $user_id): bool
    {
        $user = User::findOrFail($user_id);

        return $user->delete();
    }

    /**
     * Get User model by email for authentication purposes (token generation)
     * This is an infrastructure-specific method needed for Sanctum integration
     */
    public function getModelByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Get User model by ID for authentication purposes (token operations)
     * This is an infrastructure-specific method needed for Sanctum integration
     */
    public function getModelById(string $id): ?User
    {
        return User::find($id);
    }

    private function modelToData(User $user): UserData
    {
        return new UserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            createdAt: $user->created_at,
            updatedAt: $user->updated_at,
            deletedAt: $user->deleted_at,
        );
    }
}
