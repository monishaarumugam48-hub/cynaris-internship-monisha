<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // 20 fake posts, each with 2 to 5 fake comments
        Post::factory()
            ->count(20)
            ->create()
            ->each(function (Post $post) {
                Comment::factory()
                    ->count(random_int(2, 5))
                    ->create(['post_id' => $post->id]);
            });
    }
}