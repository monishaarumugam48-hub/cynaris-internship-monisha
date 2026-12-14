<?php

namespace Database\Factories;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->randomElement([
                'Junior Laravel Developer', 'Full Stack Developer Intern', 'React Frontend Developer',
                'PHP Backend Developer', 'Java Full Stack Developer', 'QA Engineer', 'UI Developer',
            ]),
            'company' => fake()->company(),
            'location' => fake()->randomElement(['Bengaluru', 'Chennai', 'Hyderabad', 'Pune', 'Remote']),
            'type' => fake()->randomElement(JobListing::TYPES),
            'salary_range' => fake()->randomElement(['3-5 LPA', '4-6 LPA', '6-9 LPA', null]),
            'description' => fake()->paragraphs(3, true),
            'status' => fake()->randomElement(['open', 'open', 'open', 'closed']),
        ];
    }
}