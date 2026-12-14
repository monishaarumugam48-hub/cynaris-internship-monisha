<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $laravel = Category::firstOrCreate(['name' => 'Laravel']);
        $php = Category::firstOrCreate(['name' => 'PHP']);
        $frontend = Category::firstOrCreate(['name' => 'Frontend']);

                $this->call(JobBoardSeeder::class);

        $articles = [
            [$laravel, 'Understanding MVC in Laravel', 'published',
                'MVC splits an application into Model, View and Controller so each part has one job.'],
            [$laravel, 'Route Model Binding Explained', 'published',
                'Laravel can turn the {article} part of a URL into an Article model automatically.'],
            [$php, 'PHP Sessions and Flash Data', 'draft',
                'Flash data is stored in the session for one request, which is perfect for success messages.'],
            [$frontend, 'Responsive Layouts with Grid', 'published',
                'CSS Grid makes it easy to move from one column on phones to three on desktops.'],
                        
        ];

        foreach ($articles as [$category, $title, $status, $body]) {
            Article::firstOrCreate(
                ['title' => $title],
                [
                    'category_id' => $category->id,
                    'author' => 'Monisha',
                    'status' => $status,
                    'body' => $body,
                ]
            );
        }
    }
}
