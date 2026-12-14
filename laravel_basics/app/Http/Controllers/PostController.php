<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    /** GET /api/posts?page=1&q=laravel&status=published  -> 200 */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $posts = Post::withCount('comments')
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    /** GET /api/posts/{post}  -> 200, or 404 if missing */
    public function show(Post $post): PostResource
    {
        $post->loadCount('comments')
            ->load(['comments' => fn ($query) => $query->where('approved', true)->latest()]);

        return new PostResource($post);
    }

    /** POST /api/posts  -> 201 Created, or 422 if invalid, or 401 without a token */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Post::create($request->validated());
        $post->loadCount('comments');

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.posts.show', $post));

                    Log::info('Post created', ['post_id' => $post->id, 'user_id' => auth()->id()]);
    }

          

    /** PUT /api/posts/{post}  -> 200, 404, 422 or 401 */
    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        $post->update($request->validated());

        return new PostResource($post->loadCount('comments'));

                Log::warning('Post deleted', ['post_id' => $post->id, 'title' => $post->title, 'user_id' => auth()->id()]);
    }


    /** DELETE /api/posts/{post}  -> 204 No Content, 404 or 401 */
    public function destroy(Post $post): Response
    {
        $post->delete();

        return response()->noContent();
    }
}