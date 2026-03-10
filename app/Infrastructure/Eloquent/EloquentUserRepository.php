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

    public function createAuthToken(string $user_id): string
    {
        $user = User::findOrFail($user_id);
        
        return $user->createToken('auth-token')->plainTextToken;
    }

    public function verifyCredentials(string $email, string $password): bool
    {
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return false;
        }
        
        return Hash::check($password, $user->password);
    }

    public function getAuthTokenForCredentials(string $email): string
    {
        $user = User::where('email', $email)->firstOrFail();
        
        return $user->createToken('auth-token')->plainTextToken;
    }

    public function revokeCurrentToken(string $user_id): void
    {
        $user = User::find($user_id);
        
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }
    }

    private function modelToData(User $user): UserData
    {
        return new UserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            created_at: $user->created_at,
            updated_at: $user->updated_at,
            deleted_at: $user->deleted_at,
        );
    }
}
