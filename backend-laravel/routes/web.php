<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return "このページについて";
});

Route::get('/admin/recipes', function () {
    return "管理者用レシピページ";
});

Route::get('/admin/recipes/{id}', function (int $id) {
    return "管理者用レシピ詳細ページ： id {$id}";
});