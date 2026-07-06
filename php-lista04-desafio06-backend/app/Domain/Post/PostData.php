<?php

namespace App\Domain\Post;

use DateTimeInterface;

readonly class PostData
{
    public function __construct(
        public string $id,
        public string $title,
        public string $content,
        public string $authorId,
        public PostStatus $status,
        public DateTimeInterface $createdAt,
        public DateTimeInterface $updatedAt,
        public ?DateTimeInterface $deletedAt = null,
        public ?string $authorName = null,
        public ?string $publishedAt = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'author_id' => $this->authorId,
            'status' => $this->status->value,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deletedAt?->format('Y-m-d H:i:s'),
            'author_name' => $this->authorName,
            'published_at' => $this->publishedAt,
        ];
    }
}
