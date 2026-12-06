<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    /** GET / : home page */
    public function home(): View
    {
        $title = 'Welcome to Laravel Basics';
        $intern = 'Monisha';
        $company = 'Cynaris Solutions';
        $topics = ['Routing', 'Controllers', 'Blade Layouts', 'Passing Data', 'Validation'];

        // compact() builds ['title' => $title, ...] for the view
        return view('home', compact('title', 'intern', 'company', 'topics'));
    }

    /** GET /about : about page */
    public function about(): View
    {
        $title = 'About This Project';
        $profile = [
            'Name' => 'Monisha',
            'Role' => 'Full Stack Developer Intern',
            'Location' => 'Bengaluru',
            'Learning' => 'Laravel 5 routes, 2 controllers, Blade layout',
        ];

        return view('about', compact('title', 'profile'));
    }

    /** GET /courses : courses page */
    public function courses(): View
    {
        $title = 'Courses';
        $courses = [
            ['name' => 'HTML & CSS', 'level' => 'Beginner', 'weeks' => 2],
            ['name' => 'JavaScript', 'level' => 'Beginner', 'weeks' => 2],
            ['name' => 'PHP', 'level' => 'Intermediate', 'weeks' => 1],
            ['name' => 'Laravel', 'level' => 'Intermediate', 'weeks' => 2],
        ];
        $totalWeeks = array_sum(array_column($courses, 'weeks'));

        return view('courses', compact('title', 'courses', 'totalWeeks'));
    }
}
