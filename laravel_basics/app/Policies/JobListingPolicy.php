<?php

namespace App\Policies;

use App\Models\JobListing;
use App\Models\User;

class JobListingPolicy
{
    /** Only the employer who posted the job may edit it */
    public function update(User $user, JobListing $job): bool
    {
        return $user->id === $job->user_id;
    }

    public function delete(User $user, JobListing $job): bool
    {
        return $user->id === $job->user_id;
    }
}