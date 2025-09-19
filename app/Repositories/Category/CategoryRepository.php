<?php

namespace App\Repositories\Category;

use App\Models\Category;

class CategoryRepository
{
  public function create(array $data): Category
  {
    $category = Category::create($data);

    return $category;
  }

  public function delete(Category $category)
  {
    try {
      $category->delete();
    } catch (\Exception $e) {
      \Log::debug($e->getMessage());
      return false;
    }

    return true;
  }

  public function list()
  {
    return Category::paginate(10);
  }
}