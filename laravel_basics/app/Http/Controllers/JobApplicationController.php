<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    /** POST /jobs/{job}/apply */
    public function store(Request $request, JobListing $job): RedirectResponse
    {
        abort_if($job->user_id === $request->user()->id, 403, 'You cannot apply to your own job.');
        abort_if($job->status !== 'open', 403, 'This job is closed.');

        $validated = $request->validate([
            'cover_letter' => ['required', 'string', 'min:20', 'max:2000'],
        ]);

        if ($job->applications()->where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('jobs.show', $job)->with('error', 'You have already applied to this job.');
        }

        $job->applications()->create([
            'user_id' => $request->user()->id,
            'cover_letter' => $validated['cover_letter'],
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Application submitted. Good luck!');
    }

    /** GET /my-applications */
    public function index(Request $request): View
    {
        $title = 'My Applications';
        $applications = $request->user()->jobApplications()->with('jobListing')->latest()->get();

        return view('applications.index', compact('title', 'applications'));
    }
}