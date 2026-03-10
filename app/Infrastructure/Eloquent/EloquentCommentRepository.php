<?php

namespace App\Infrastructure\Eloquent;

use App\Domain\Comment\CommentData;
use App\Domain\Comment\CommentRepositoryInterface;
use App\Models\Comment;

class EloquentCommentRepository implements CommentRepositoryInterface
{
    public function create(array $data): CommentData
    {
        $comment = Comment::create($data);
        
        return $this->modelToData($comment);
    }

    public function findById(string $id): ?CommentData
    {
        $comment = Comment::find($id);
        
        return $comment ? $this->modelToData($comment) : null;
    }

    public function findByPostId(string $post_id): array
    {
        $comments = Comment::where('post_id', $post_id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return $comments->map(fn(Comment $comment) => $this->modelToData($comment))->all();
    }

    public function delete(string $comment_id): bool
    {
        $comment = Comment::findOrFail($comment_id);
        
        return $comment->delete();
    }

    private function modelToData(Comment $comment): CommentData
    {
        return new CommentData(
            id: $comment->id,
            post_id: $comment->post_id,
            author_id: $comment->author_id,
            content: $comment->content,
            created_at: $comment->created_at,
            updated_at: $comment->updated_at,
            deleted_at: $comment->deleted_at,
        );
    }
}
