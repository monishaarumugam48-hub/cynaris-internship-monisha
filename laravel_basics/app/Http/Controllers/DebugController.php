<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class DebugController extends Controller
{
    /** GET /debug/report : total views per status (FIXED) */
    public function report(): JsonResponse
    {
        $posts = Post::all();

        $viewsByStatus = [];

        foreach ($posts as $post) {
            // FIX: start from 0 when the key does not exist yet, then ADD
            $viewsByStatus[$post->status] = ($viewsByStatus[$post->status] ?? 0) + $post->views;
        }

        Log::info('Views report generated', [
            'posts' => $posts->count(),
            'totals' => $viewsByStatus,
        ]);

        return response()->json([
            'posts_counted' => $posts->count(),
            'views_by_status' => $viewsByStatus,
        ]);
    }
}