<?php

namespace App\Domain\Post;

interface PostRepositoryInterface
{
    public function create(array $data): PostData;

    public function findById(string $id, bool $include_non_published = false): ?PostData;

    /**
     * @return PostData[]
     */
    public function findPublished(): array;

    public function update(string $post_id, array $data): PostData;

    public function delete(string $post_id): bool;

    public function archive(string $post_id): PostData;
}
