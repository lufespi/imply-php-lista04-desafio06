<?php

namespace App\Domain\Comment;

use DateTimeInterface;

readonly class CommentData
{
    public function __construct(
        public string $id,
        public string $post_id,
        public string $author_id,
        public string $content,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
        public ?DateTimeInterface $deleted_at = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'post_id' => $this->post_id,
            'author_id' => $this->author_id,
            'content' => $this->content,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
}
