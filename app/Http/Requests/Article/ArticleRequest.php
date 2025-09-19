<?php

namespace App\Http\Requests\Article;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class ArticleRequest extends BaseRequest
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
    public function rules(Request $request): array
    {

        return [
            'title'        => 'required|string|min:3',
            'excerpt'      => 'required|string|min:3|max:50',
            'content'      => 'required|string|min:3|max:300',
            'thumbnail'    => 'nullable|file',
            'user_id'      => 'required|exists:users,id',
            'status'       => 'nullable|in:draft,published',
            'published_at' => 'nullable'
        ];
    }
}
