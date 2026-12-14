<?php

namespace Database\Seeders;

use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobBoardSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts for local testing (password: "password")
        $employer = User::factory()->create(['name' => 'Demo Employer', 'email' => 'employer@example.com']);
        $candidate = User::factory()->create(['name' => 'Demo Candidate', 'email' => 'candidate@example.com']);

        $jobs = JobListing::factory()->count(20)->create(['user_id' => $employer->id]);

        foreach ($jobs->take(8) as $job) {
            JobApplication::factory()->create(['job_listing_id' => $job->id, 'user_id' => $candidate->id]);
            JobApplication::factory()->count(2)->create(['job_listing_id' => $job->id]);
        }
    }
}