<?php

namespace App\Domain\User;

interface UserRepositoryInterface
{
    public function create(array $data): UserData;

    public function findById(string $id): ?UserData;

    public function findByEmail(string $email): ?UserData;

    public function update(string $user_id, array $data): UserData;

    public function delete(string $user_id): bool;
}
