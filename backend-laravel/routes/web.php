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
