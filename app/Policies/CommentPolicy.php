<?php

namespace App\Policies;

use App\Domain\Comment\CommentData;
use App\Models\User;

class CommentPolicy
{
    public function delete(User $user, CommentData $comment): bool
    {
        return $comment->author_id === $user->id;
    }
}
