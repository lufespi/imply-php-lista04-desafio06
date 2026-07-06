<?php

namespace App\Domain\User;

use DateTimeInterface;

readonly class UserData
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public DateTimeInterface $createdAt,
        public DateTimeInterface $updatedAt,
        public ?DateTimeInterface $deletedAt = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deletedAt?->format('Y-m-d H:i:s'),
        ];
    }
}
