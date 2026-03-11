<?php

namespace App\Domain\Comment;

use DateTimeInterface;

readonly class CommentData
{
    public function __construct(
        public string $id,
        public string $postId,
        public string $authorId,
        public string $content,
        public DateTimeInterface $createdAt,
        public DateTimeInterface $updatedAt,
        public ?DateTimeInterface $deletedAt = null,
        public ?string $authorName = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'post_id' => $this->postId,
            'author_id' => $this->authorId,
            'content' => $this->content,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deletedAt?->format('Y-m-d H:i:s'),
            'author_name' => $this->authorName,
        ];
    }
}
