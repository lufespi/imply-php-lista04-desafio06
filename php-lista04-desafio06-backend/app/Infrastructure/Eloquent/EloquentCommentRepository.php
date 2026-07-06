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
        if (!$comment->relationLoaded('author')) {
            $comment->load('author');
        }

        return new CommentData(
            id: $comment->id,
            postId: $comment->post_id,
            authorId: $comment->author_id,
            content: $comment->content,
            createdAt: $comment->created_at,
            updatedAt: $comment->updated_at,
            deletedAt: $comment->deleted_at,
            authorName: $comment->author?->name ?? 'Usuário Desconhecido',
        );
    }
}
