<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories=Category::orderBy('id', 'asc')->withCount('items')->get();
        return view('categories.index',['categories' => $categories]);
    }
}
