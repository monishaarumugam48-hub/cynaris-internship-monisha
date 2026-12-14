<?php

namespace App\Http\Requests;

use App\Models\JobListing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // login is enforced by the auth middleware and ownership by the policy
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'company' => ['required', 'string', 'min:2', 'max:80'],
            'location' => ['required', 'string', 'min:2', 'max:80'],
            'type' => ['required', Rule::in(JobListing::TYPES)],
            'salary_range' => ['nullable', 'string', 'max:40'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'status' => ['required', Rule::in(['open', 'closed'])],
        ];
    }
}