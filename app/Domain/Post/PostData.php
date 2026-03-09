<?php

namespace App\Domain\Post;

use DateTimeInterface;

readonly class PostData
{
    public function __construct(
        public string $id,
        public string $title,
        public string $content,
        public string $author_id,
        public PostStatus $status,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
        public ?DateTimeInterface $deleted_at = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'author_id' => $this->author_id,
            'status' => $this->status->value,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
}
