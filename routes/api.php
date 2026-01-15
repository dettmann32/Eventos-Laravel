<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PostsController as AdminPostsController;
use App\Http\Controllers\User\PostsController as UserPostsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;

// Posts Routes As admin
Route::put('/posts/{id}', [AdminPostsController::class, 'update'])->middleware(['auth:sanctum', 'admin']);
Route::delete('/posts/{id}', [AdminPostsController::class, 'destroy'])->middleware(['auth:sanctum', 'admin']);

// Posts Routes for Users
Route::get('/user/posts', [UserPostsController::class, 'index']);
Route::get('/user/posts/{id}', [UserPostsController::class, 'show']);
Route::post('/user/posts', [UserPostsController::class, 'store'])->middleware(['auth:sanctum']);

Route::get('/user/ownposts', [UserPostsController::class, 'showOwnPosts'])->middleware(['auth:sanctum']);

Route::put('/user/ownposts/{id}', [UserPostsController::class, 'userUpdateOwnPosts'])->middleware(['auth:sanctum']);

Route::delete('/user/ownposts/{id}', [UserPostsController::class, 'userDestroyOwnPosts'])->middleware(['auth:sanctum']);



// User Routes As admin
Route::get('/users', [UserController::class, 'index'])->middleware(['auth:sanctum', 'admin']);

Route::get('/users/{id}', [UserController::class, 'show'])->middleware(['auth:sanctum']);

Route::post('/users', [UserController::class, 'store']);

Route::put('/users/{id}', [UserController::class, 'update'])->middleware(['auth:sanctum', 'admin']);

Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware(['auth:sanctum', 'admin']);




// Authentication Routes
Route::post('/login', [LoginController::class, 'login']);

