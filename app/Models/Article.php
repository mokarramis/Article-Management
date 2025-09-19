<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{

    const ARTICLE_PATH = 'article';

    protected $fillable = [
        'title', 'excerpt', 'content', 'thumbnail', 'user_id', 'status', 'published_at'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function image()
    {
        return asset('storage/' . self::ARTICLE_PATH . '/' . $this->thumbnail);
    }
}
