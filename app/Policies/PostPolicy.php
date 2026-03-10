<?php

namespace App\Policies;

use App\Domain\Post\PostData;
use App\Domain\Post\PostStatus;
use App\Models\User;

class PostPolicy
{
    public function update(User $user, PostData $post): bool
    {
        if ($post->author_id !== $user->id) {
            return false;
        }

        if ($post->status === PostStatus::ARCHIVED) {
            return false;
        }

        return true;
    }

    public function delete(User $user, PostData $post): bool
    {
        return $post->author_id === $user->id;
    }

    public function archive(User $user, PostData $post): bool
    {
        return $post->author_id === $user->id;
    }
}
