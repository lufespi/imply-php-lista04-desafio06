<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Services\PostService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private PostService $postService
    ) {}

    public function index(): JsonResponse
    {
        $posts = $this->postService->getPublishedPosts();

        // Convert DTOs to arrays
        $posts_array = array_map(fn($post) => $post->toArray(), $posts);

        return response()->json($posts_array, 200);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $this->postService->createPost(
            $request->validated(),
            $request->user()->id
        );

        return response()->json($post->toArray(), 201);
    }

    public function show(string $id): JsonResponse
    {
        $post = $this->postService->getPostById($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        return response()->json($post->toArray(), 200);
    }

    public function update(UpdatePostRequest $request, string $id): JsonResponse
    {
        $post = $this->postService->getPostByIdForUpdate($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        // Check authorization with DTO
        $this->authorize('update', $post);

        $updated_post = $this->postService->updatePost($id, $request->validated());

        return response()->json($updated_post->toArray(), 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $post = $this->postService->getPostByIdForUpdate($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        // Check authorization with DTO
        $this->authorize('delete', $post);

        $this->postService->deletePost($id);

        return response()->json(null, 204);
    }

    public function archive(Request $request, string $id): JsonResponse
    {
        $post = $this->postService->getPostByIdForUpdate($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        // Check authorization with DTO
        $this->authorize('archive', $post);

        $archived_post = $this->postService->archivePost($id);

        return response()->json($archived_post->toArray(), 200);
    }
}
