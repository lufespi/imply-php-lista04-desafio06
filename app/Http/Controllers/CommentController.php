<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Services\CommentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private CommentService $commentService
    ) {}

    public function index(string $post_id): JsonResponse
    {
        try {
            $comments = $this->commentService->getCommentsByPostId($post_id);

            // Convert DTOs to arrays
            $comments_array = array_map(fn($comment) => $comment->toArray(), $comments);

            return response()->json($comments_array, 200);
        } catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function store(StoreCommentRequest $request, string $post_id): JsonResponse
    {
        try {
            $comment = $this->commentService->createComment(
                $post_id,
                $request->validated(),
                $request->user()->id
            );

            return response()->json($comment->toArray(), 201);
        } catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (\Symfony\Component\HttpKernel\Exception\BadRequestHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $comment = $this->commentService->getCommentById($id);

        if (!$comment) {
            return response()->json(['message' => 'Comentário não encontrado.'], 404);
        }

        // Check authorization with DTO
        $this->authorize('delete', $comment);

        $this->commentService->deleteComment($id);

        return response()->json(null, 204);
    }
}
