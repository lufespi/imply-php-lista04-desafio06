<?php

namespace App\Services;

use App\Domain\Post\PostData;
use App\Domain\Post\PostRepositoryInterface;
use App\Domain\Post\PostStatus;

class PostService
{
    public function __construct(
        private PostRepositoryInterface $postRepository
    ) {}

    public function createPost(array $data, string $author_id): PostData
    {
        $data['author_id'] = $author_id;
        $data['status'] = $data['status'] ?? PostStatus::DRAFT->value;

        return $this->postRepository->create($data);
    }

    /**
     * @return PostData[]
     */
    public function getPublishedPosts(): array
    {
        return $this->postRepository->findPublished();
    }

    public function getPostById(string $id): ?PostData
    {
        return $this->postRepository->findById($id, false);
    }

    public function getPostByIdForUpdate(string $id): ?PostData
    {
        return $this->postRepository->findById($id, true);
    }

    public function updatePost(string $post_id, array $data): PostData
    {
        return $this->postRepository->update($post_id, $data);
    }

    public function deletePost(string $post_id): bool
    {
        return $this->postRepository->delete($post_id);
    }

    public function archivePost(string $post_id): PostData
    {
        return $this->postRepository->archive($post_id);
    }
}
