<?php

namespace App\Http\Resources\Article;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'excerpt'      => $this->excerpt,
            'content'      => $this->content,
            'thumbnail'    => $this->image($this->thumbnail),
            'user_id'      => $this->user_id,
            'status'       => $this->status, 
            'published_at' => $this->published_at, 
            'categories'   => $this->categories
        ];
    }
}
