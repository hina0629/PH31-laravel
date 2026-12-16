<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeControllers;
use App\Http\Controllers\Admin\RecipeController;

// ルーティングはとりあえずコントローラーとアクションを作って文字を返す
Route::get('/', [HomeControllers::class, 'index']);
Route::get('/about', [HomeControllers::class, 'about']);

Route::get('/admin/recipes', [RecipeController::class, 'index']);
Route::get('/admin/recipes/{id}', [RecipeController::class, 'show']);