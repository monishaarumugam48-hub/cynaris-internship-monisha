<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DbDemoController extends Controller
{
    public function index(): View
    {
        $title = 'Database Integration';

        // 1. where() + orderBy() + limit()
        $topPublished = Post::where('status', 'published')
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        // 2. Eager loading with with()
        $latestWithComments = Post::with('comments')
            ->latest()
            ->take(5)
            ->get();

        // 3. Count related rows without loading them
        $mostCommented = Post::withCount('comments')
            ->orderByDesc('comments_count')
            ->take(5)
            ->get();

        // 4. belongsTo side, eager loaded, with a where() on the comments
        $approvedComments = Comment::with('post')
            ->where('approved', true)
            ->latest()
            ->take(5)
            ->get();

        // 5. N+1 problem vs eager loading: count the real SQL queries
        DB::enableQueryLog();
        foreach (Post::take(5)->get() as $post) {
            $post->comments->count();           // lazy: 1 extra query per post
        }
        $lazyQueries = count(DB::getQueryLog());

        DB::flushQueryLog();
        foreach (Post::with('comments')->take(5)->get() as $post) {
            $post->comments->count();           // eager: no extra queries
        }
        $eagerQueries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $stats = [
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'drafts' => Post::where('status', 'draft')->count(),
            'published' => Post::published()->count(),
        ];

        return view('db-demo', compact(
            'title', 'topPublished', 'latestWithComments', 'mostCommented',
            'approvedComments', 'lazyQueries', 'eagerQueries', 'stats'
        ));
    }
}
