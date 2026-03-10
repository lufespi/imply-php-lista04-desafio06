<?php

namespace App\Services;

use App\Domain\Comment\CommentData;
use App\Domain\Comment\CommentRepositoryInterface;
use App\Domain\Post\PostRepositoryInterface;
use App\Domain\Post\PostStatus;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CommentService
{
    public function __construct(
        private CommentRepositoryInterface $commentRepository,
        private PostRepositoryInterface $postRepository
    ) {}

    public function createComment(string $post_id, array $data, string $author_id): CommentData
    {
        $post = $this->postRepository->findById($post_id, true);

        if (!$post) {
            throw new NotFoundHttpException('Post não encontrado.');
        }

        if ($post->status === PostStatus::ARCHIVED) {
            throw new BadRequestHttpException('Não é possível comentar em posts arquivados.');
        }

        $data['post_id'] = $post_id;
        $data['author_id'] = $author_id;

        return $this->commentRepository->create($data);
    }

    /**
     * @return CommentData[]
     */
    public function getCommentsByPostId(string $post_id): array
    {
        $post = $this->postRepository->findById($post_id, true);

        if (!$post) {
            throw new NotFoundHttpException('Post não encontrado.');
        }

        return $this->commentRepository->findByPostId($post_id);
    }

    public function getCommentById(string $id): ?CommentData
    {
        return $this->commentRepository->findById($id);
    }

    public function deleteComment(string $comment_id): bool
    {
        return $this->commentRepository->delete($comment_id);
    }
}
