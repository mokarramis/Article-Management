<?php

namespace App\Http\Requests\Article;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                'title'        => 'required|string|min:3',
                'excerpt'      => 'required|string|min:3|max:50',
                'content'      => 'required|string|min:3|max:300',
                'status'       => 'nullable|in:draft,published',
                'published_at' => 'nullable'
            ];
    }
}
