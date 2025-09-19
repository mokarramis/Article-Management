<?php

namespace App\Repositories\Article;

use App\Models\Article;

class ArticleRepository{

  public function create(array $data): Article
  {
    $article = Article::create($data);

    if (array_key_exists('thumbnail', $data)) {
      // save in storage
      $image = $this->addImage($data['thumbnail']);
      // save in table
      $article->thumbnail = $image;
      $article->save();
    }

    return $article;
  }

  public function delete(Article $article): bool
  {
    try {
      $article->delete();
      $article->categories()->detach();
    } catch (\Exception $e) {
      \Log::debug($e->getMessage());
      return false;
    }

    return true;
  }

  public function attach($data): bool
  {
    $article = Article::where('id', $data['article_id'])->first();
    try {
      $article->categories()->sync(json_decode($data['categories'], true));
    } catch (\Exception $e) {
      \Log::debug($e->getMessage());
      return false;
    }

    return true;
  }

  public function addImage($file)
  {
    $image = last(explode('/', $file->store(Article::ARTICLE_PATH, 'public')));
    
    return $image;
  }

  public function update(Article $article, $data): bool
  {
    try {
      $article->update($data);
    } catch (\Exception $e) {
      \Log::debug($e->getMessage());
      return false;
    }

    return true;
  }

  public function changeStatus($article, $status)
  {
    $article->status = $status;
    $article->save();

    return $article;
  }

}