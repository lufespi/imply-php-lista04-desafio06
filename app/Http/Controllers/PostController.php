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

        $posts_array = array_map(function($post) {
            $postModel = \App\Models\Post::with('author')->find($post->id);
            $data = $post->toArray();
            $data['author_name'] = $postModel->author->name ?? 'Usuário Desconhecido';
            $data['published_at'] = $post->status->value === 'PUBLISHED'
                ? $post->createdAt->format('Y-m-d H:i:s')
                : null;
            return $data;
        }, $posts);

        return response()->json($posts_array, 200);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $this->postService->createPost(
            $request->validated(),
            $request->user()->id
        );

        $postModel = \App\Models\Post::with('author')->find($post->id);
        $data = $post->toArray();
        $data['author_name'] = $postModel->author->name ?? 'Usuário Desconhecido';
        $data['published_at'] = $post->status->value === 'PUBLISHED'
            ? $post->createdAt->format('Y-m-d H:i:s')
            : null;

        return response()->json($data, 201);
    }

    public function show(string $id): JsonResponse
    {
        $post = $this->postService->getPostById($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        $postModel = \App\Models\Post::with('author')->find($post->id);
        $data = $post->toArray();
        $data['author_name'] = $postModel->author->name ?? 'Usuário Desconhecido';
        $data['published_at'] = $post->status->value === 'PUBLISHED'
            ? $post->createdAt->format('Y-m-d H:i:s')
            : null;

        return response()->json($data, 200);
    }

    public function update(UpdatePostRequest $request, string $id): JsonResponse
    {
        $post = $this->postService->getPostByIdForUpdate($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

        $this->authorize('update', $post);

        $updated_post = $this->postService->updatePost($id, $request->validated());

        $postModel = \App\Models\Post::with('author')->find($updated_post->id);
        $data = $updated_post->toArray();
        $data['author_name'] = $postModel->author->name ?? 'Usuário Desconhecido';
        $data['published_at'] = $updated_post->status->value === 'PUBLISHED'
            ? $updated_post->createdAt->format('Y-m-d H:i:s')
            : null;

        return response()->json($data, 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $post = $this->postService->getPostByIdForUpdate($id);

        if (!$post) {
            return response()->json(['message' => 'Post não encontrado.'], 404);
        }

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

        $postModel = \App\Models\Post::with('author')->find($archived_post->id);
        $data = $archived_post->toArray();
        $data['author_name'] = $postModel->author->name ?? 'Usuário Desconhecido';
        $data['published_at'] = $archived_post->status->value === 'PUBLISHED'
            ? $archived_post->createdAt->format('Y-m-d H:i:s')
            : null;

        return response()->json($data, 200);
    }
}
