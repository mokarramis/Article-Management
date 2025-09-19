<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use App\Repositories\Category\CategoryRepository;
use App\Traits\Response;

class CategoryController extends Controller
{
    use Response;

    public function __construct(public CategoryRepository $categoryRepository)
    {
        
    }
    
    public function create(CategoryRequest $request)
    {
        $data = $request->validated();
        $category = $this->categoryRepository->create($data);

        return $this->SuccessResponse($category, 'created', 200);
    }

    public function delete(Category $category)
    {
        $this->categoryRepository->delete($category);

        return $this->SuccessResponse([], 'deleted', 200);
    }

    public function update()
    {

    }

    public function list()
    {
        $categories = $this->categoryRepository->list();

        return $this->SuccessResponse(CategoryResource::collection($categories), 'list', 200);
    }
}
