<?php
// php artisan make:controller HomeControllers でできる

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeControllers extends Controller
{
    // action と言われる関数を定義する（ public は無くても動く）
    // 静的ルーティング
    public function index() {
        return view('welcome');
    }

    public function about() {
    return "このページについて";
    }
}
