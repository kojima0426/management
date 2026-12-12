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

    public function destroy(Category $category){

         if($category->items()->exists()){
        return redirect()->route('categories.index')->with('error', 'このカテゴリを使っている商品があるため削除できません。');
        }
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'カテゴリが削除されました。');
     }
}
