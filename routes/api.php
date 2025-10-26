<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\FollowingController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\StoryViewsController;

// ================== AUTH ==================
Route::post('/register', [UserController::class, 'store']);
Route::post('/login', [UserController::class, 'login']);

// ================== PUBLIC USER ROUTES ==================
Route::get('/userlist', [UserController::class, 'showall']);
Route::post('/update/{id}', [UserController::class, 'update']);
Route::delete('/delete/{id}', [UserController::class, 'destroy']);

// ================== PROTECTED ROUTES ==================
Route::middleware('auth:sanctum')->group(function () {

    // Current authenticated user
    Route::get('/me', [UserController::class, 'user']); 
    Route::post('/logout', [UserController::class, 'sigout']);

    // ------------------ POSTS ------------------
    Route::post('/post', [PostsController::class, 'store']);
    Route::get('/posts', [PostsController::class, 'showall']);
    Route::post('/post/{id}', [PostsController::class, 'update']);
    Route::delete('/post/{id}', [PostsController::class, 'destroy']);
    Route::get('/my-posts', [PostsController::class, 'me']); // Posts by logged-in user
    Route::get('/count-posts', [PostsController::class, 'countposts']);
    Route::get('/users/{id}/posts', [PostsController::class, 'userPosts']);

    // ------------------ COMMENTS ------------------
    Route::post('/comment', [CommentController::class, 'store']);
    Route::get('/comments/{postId}', [CommentController::class, 'show']);
    Route::get('/comments', [CommentController::class, 'allcomments']);
    Route::put('/comment/{id}', [CommentController::class, 'update']);
    Route::delete('/comment/{id}', [CommentController::class, 'destroy']);


    // ------------------ LIKES ------------------
    Route::post('/like-dislike/{id}', [LikesController::class, 'likeorunlike']);
    Route::get('/likes', [LikesController::class, 'showall']);

    // ------------------ Fllowing ------------------
    Route::post('/following/{id}', [FollowingController::class, 'followerOrUnfollow']);
    // Route::post('/unfollow/{id}', [FollowingController::class, 'unfollower']);
    Route::get('/following', [FollowingController::class, 'showAll']);
    Route::get('/my-following', [FollowingController::class, 'me']); 
    Route::get('/count-following', [FollowingController::class, 'countfollowing']);

    // ------------------ Followes ------------------
    Route::get('/fllowers', [FollowerController::class, 'ShowAll']); 
    Route::get('/count-followers', [FollowerController::class, 'countfollowers']);
    Route::get('/my-followers', [FollowerController::class, 'me']);

    // ------------------ STORIES ------------------
    Route::post('/story', [StoryController::class, 'store']);
    Route::get('/stories', [StoryController::class, 'showall']);
    Route::delete('/story/{id}', [StoryController::class, 'destroy']);

    // ------------------ STORY VIEWS ------------------
    Route::get('/story-views', [StoryViewsController::class, 'showall']);
});
