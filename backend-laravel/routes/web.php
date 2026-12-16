<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeControllers;

// ルーティングはとりあえずコントローラーとアクションを作って文字を返す
Route::get('/', [HomeControllers::class, 'index']);

Route::get('/about', [HomeControllers::class, 'about']);

Route::get('/admin/recipes', function () {
    return "管理者用レシピページ";
});

Route::get('/admin/recipes/{id}', function (int $id) {
    return "管理者用レシピ詳細ページ： id {$id}";
});