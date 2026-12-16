<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index()
    {
        return "APIのトップです！";
    }

    public function show(int $id)
    {
        return "APIのレシピ詳細：{$id}";
    }
}
