<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /** GET /posts : paginated list with optional search */
    public function index(Request $request): View
    {
        $title = 'Blog Posts';
        $search = trim((string) $request->query('q', ''));

        $posts = Post::withCount('comments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                          ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)          // 6 posts per page
            ->withQueryString();   // keeps ?q=... when moving between pages

        return view('posts.index', compact('title', 'posts', 'search'));
    }

    /** GET /posts/create */
    public function create(): View
    {
        $title = 'New Post';

        return view('posts.create', compact('title'));
    }

    /** POST /posts : the Form Request validates BEFORE this method runs */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = Post::create($request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post created successfully.');
    }

    /** GET /posts/{post} : route model binding */
    public function show(Post $post): View
    {
        $title = $post->title;
        $post->load(['comments' => fn ($query) => $query->where('approved', true)->latest()]);

        return view('posts.show', compact('title', 'post'));
    }

    /** GET /posts/{post}/edit */
    public function edit(Post $post): View
    {
        $title = 'Edit Post';

        return view('posts.edit', compact('title', 'post'));
    }

    /** PUT/PATCH /posts/{post} */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post updated successfully.');
    }

    /** DELETE /posts/{post} */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted.');
    }
}