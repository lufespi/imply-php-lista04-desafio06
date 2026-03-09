<?php

namespace App\Domain\User;

interface UserRepositoryInterface
{
    public function create(array $data): UserData;
    
    public function findById(string $id): ?UserData;
    
    public function findByEmail(string $email): ?UserData;
    
    public function update(string $user_id, array $data): UserData;
    
    public function delete(string $user_id): bool;
    
    public function createAuthToken(string $user_id): string;
    
    public function verifyCredentials(string $email, string $password): bool;
    
    public function getAuthTokenForCredentials(string $email): string;
    
    public function revokeCurrentToken(string $user_id): void;
}
