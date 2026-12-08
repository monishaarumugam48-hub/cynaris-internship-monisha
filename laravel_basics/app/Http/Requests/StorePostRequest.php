<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /** Who may submit this form? (no login system yet, so everyone) */
    public function authorize(): bool
    {
        return true;
    }

    /** Validation rules: required, min, max, unique */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150', 'unique:posts,title'],
            'author' => ['required', 'string', 'min:2', 'max:60'],
            'status' => ['required', 'in:draft,published'],
            'body' => ['required', 'string', 'min:20', 'max:5000'],
        ];
    }

    /** Friendly error messages */
    public function messages(): array
    {
        return [
            'title.unique' => 'A post with this title already exists. Please choose another title.',
            'body.min' => 'The post body must be at least 20 characters.',
        ];
    }
}