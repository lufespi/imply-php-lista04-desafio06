<?php

namespace App\Infrastructure\Eloquent;

use App\Domain\Post\PostData;
use App\Domain\Post\PostRepositoryInterface;
use App\Domain\Post\PostStatus;
use App\Models\Post;

class EloquentPostRepository implements PostRepositoryInterface
{
    public function create(array $data): PostData
    {
        $post = Post::create($data);

        return $this->modelToData($post);
    }

    public function findById(string $id, bool $include_non_published = false): ?PostData
    {
        $query = Post::query();

        if (!$include_non_published) {
            $query->where('status', PostStatus::PUBLISHED->value);
        }

        $post = $query->find($id);

        return $post ? $this->modelToData($post) : null;
    }

    public function findPublished(): array
    {
        $posts = Post::where('status', PostStatus::PUBLISHED->value)
            ->orderBy('created_at', 'desc')
            ->get();

        return $posts->map(fn(Post $post) => $this->modelToData($post))->all();
    }

    public function update(string $post_id, array $data): PostData
    {
        $post = Post::findOrFail($post_id);
        $post->update($data);

        return $this->modelToData($post->fresh());
    }

    public function delete(string $post_id): bool
    {
        $post = Post::findOrFail($post_id);

        return $post->delete();
    }

    public function archive(string $post_id): PostData
    {
        $post = Post::findOrFail($post_id);
        $post->status = PostStatus::ARCHIVED;
        $post->save();

        return $this->modelToData($post->fresh());
    }

    private function modelToData(Post $post): PostData
    {
        if (!$post->relationLoaded('author')) {
            $post->load('author');
        }

        return new PostData(
            id: $post->id,
            title: $post->title,
            content: $post->content,
            authorId: $post->author_id,
            status: $post->status,
            createdAt: $post->created_at,
            updatedAt: $post->updated_at,
            deletedAt: $post->deleted_at,
            authorName: $post->author?->name ?? 'Usuário Desconhecido',
            publishedAt: $post->status->value === 'PUBLISHED'
                ? $post->created_at->format('Y-m-d H:i:s')
                : null,
        );
    }

}
