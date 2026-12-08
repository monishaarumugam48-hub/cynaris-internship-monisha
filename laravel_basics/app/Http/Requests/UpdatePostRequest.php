<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ignore() lets the post keep its own title
            'title' => [
                'required', 'string', 'min:5', 'max:150',
                Rule::unique('posts', 'title')->ignore($this->route('post')),
            ],
            'author' => ['required', 'string', 'min:2', 'max:60'],
            'status' => ['required', 'in:draft,published'],
            'body' => ['required', 'string', 'min:20', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'A post with this title already exists. Please choose another title.',
            'body.min' => 'The post body must be at least 20 characters.',
        ];
    }
}