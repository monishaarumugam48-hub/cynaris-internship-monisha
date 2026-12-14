<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobListingRequest;
use App\Http\Resources\JobListingResource;
use App\Models\JobListing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class JobListingController extends Controller
{
    /** GET /api/jobs?q=&type=&location=&page=  -> 200 */
    public function index(Request $request): AnonymousResourceCollection
    {
        $jobs = JobListing::open()
            ->withCount('applications')
            ->filterBy($request->only(['q', 'type', 'location']))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return JobListingResource::collection($jobs);
    }

    /** GET /api/jobs/{job}  -> 200 or 404 */
    public function show(JobListing $job): JobListingResource
    {
        return new JobListingResource($job->loadCount('applications')->load('user'));
    }

    /** POST /api/jobs  -> 201, 401 (no token) or 422 */
    public function store(JobListingRequest $request): JsonResponse
    {
        $job = $request->user()->jobListings()->create($request->validated());

        return (new JobListingResource($job))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.jobs.show', $job));
    }

    /** PUT /api/jobs/{job}  -> 200, 401, 403 (not your job), 404 or 422 */
    public function update(JobListingRequest $request, JobListing $job): JobListingResource
    {
        Gate::authorize('update', $job);
        $job->update($request->validated());

        return new JobListingResource($job);
    }

    /** DELETE /api/jobs/{job}  -> 204, 401, 403 or 404 */
    public function destroy(JobListing $job): Response
    {
        Gate::authorize('delete', $job);
        $job->delete();

        return response()->noContent();
    }
}