<?php

namespace App\Domain\User;

use DateTimeInterface;

readonly class UserData
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
        public ?DateTimeInterface $deleted_at = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
}
