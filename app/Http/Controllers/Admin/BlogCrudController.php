<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPostStoreRequest;
use App\Models\BlogPost;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;

class BlogCrudController extends Controller
{
    protected BlogService $blogService;

    public function __construct(BlogService $blogService)
    {
        $this->blogService = $blogService;
    }

    public function store(BlogPostStoreRequest $request): JsonResponse
    {
        $post = $this->blogService->createPost($request->validated());
        return response()->json(['success' => true, 'post' => $post], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        $post = BlogPost::findOrFail($id);
        $this->blogService->deletePost($post);
        return response()->json(['success' => true, 'message' => 'Post deleted']);
    }
}
