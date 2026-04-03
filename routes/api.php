<?php

use App\Http\Controllers\Api\{
    AuthController,
    PostController,
    LikeController,
    CommentController,
    ReplyController
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user',[AuthController::class,'user']);

    Route::get('/posts',[PostController::class,'index']);
    Route::post('/posts',[PostController::class,'store']);

    Route::post('/like',[LikeController::class,'toggle']);

    Route::post('/comments',[CommentController::class,'store']);
    Route::post('/replies',[ReplyController::class,'store']);
});

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return 'All caches (config, route, view, application) have been cleared!';
});

Route::get('/ForceJsonResponse', function () {
    Artisan::call('make:middleware ForceJsonResponse');

    return 'make:middleware ForceJsonResponse - done!';
});
