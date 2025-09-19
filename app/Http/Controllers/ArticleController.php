<?php

namespace App\Http\Controllers;

use App\Http\Requests\Article\{ArticleRequest, AttachArticleRequest, UpdateArticleRequest};
use App\Http\Resources\Article\ArticleResource;
use App\Models\{Article, User};
use App\Notifications\ArticleUpdated;
use Illuminate\Http\Request;
use App\Repositories\Article\ArticleRepository;
use App\Services\Datatable;
use App\Traits\Response;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    use Response;

    public function __construct(public ArticleRepository $articleRepository)
    {}

    public function create(ArticleRequest $request)
    {
        $data = $request->validated();
        $article = $this->articleRepository->create($data);

        return $this->SuccessResponse($article, 'created', 200);
    }

    public function list(Request $request)
    {
        $whiteLit = ['title', 'status'];
        $query    = Article::query();
        $articles = new Datatable($query, $request, $whiteLit);
        
        return $this->SuccessResponse(ArticleResource::collection($articles->paginate()), 'list', 200);
    }

    public function delete(Article $article)
    {
        $this->articleRepository->delete($article);

        return $this->SuccessResponse([], 'delete', 200);
    }

    public function attach(AttachArticleRequest $request)
    {
        $data = $request->validated();
        $this->articleRepository->attach($data);

        return $this->SuccessResponse([], 'attached', 200);
    }

    public function update(Article $article, UpdateArticleRequest $articleRequest)
    {
        $data    = $articleRequest->validated();
        $article = $this->articleRepository->update($article, $data);

        return $this->SuccessResponse([], 'updated', 200);
    }

    public function changeStatusToPublish(Article $article)
    {
        $users   = User::all();
        $article = $this->articleRepository->changeStatus($article, 'published');
        
        Notification::send($users, new ArticleUpdated($article));

        return $this->SuccessResponse([], 'status published', 200);
        
    }

}
