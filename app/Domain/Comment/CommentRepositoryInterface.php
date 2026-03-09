<?php

namespace App\Domain\Comment;

interface CommentRepositoryInterface
{
    public function create(array $data): CommentData;
    
    public function findById(string $id): ?CommentData;
    
    public function findByPostId(string $post_id): array;
    
    public function delete(string $comment_id): bool;
}
