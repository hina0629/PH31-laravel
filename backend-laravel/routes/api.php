<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecipeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// api.php に書いてあれば必ず /api/ がつく
Route::get('/', [RecipeController::class, 'index']);
Route::get('/recipes/{id}', [RecipeController::class, 'show']);