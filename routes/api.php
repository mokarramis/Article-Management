<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BotController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'category'], function(){
    Route::post('create', [CategoryController::class, 'create']);
    Route::put('update/{category}', [CategoryController::class, 'update']);
    Route::get('list', [CategoryController::class, 'list']);
    Route::delete('delete/{category}', [CategoryController::class, 'delete']);
});


Route::group(['prefix' => 'article'], function(){
    Route::post('create', [ArticleController::class, 'create']);
    Route::put('update/{article}', [ArticleController::class, 'update']);
    Route::get('list', [ArticleController::class, 'list']);
    Route::delete('delete/{article}', [ArticleController::class, 'delete']);
    Route::post('attach', [ArticleController::class, 'attach']);
    Route::get('publish/{article}', [ArticleController::class, 'changeStatusToPublish']);
});

Route::group(['prefix' => 'telegram'], function(){
    Route::get('/', [BotController::class, 'setWebhook']);
    Route::post('/', [BotController::class, 'getData']);
    Route::get('/send-message', [BotController::class, 'sendMessage']);
});