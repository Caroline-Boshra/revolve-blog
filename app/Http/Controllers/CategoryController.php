<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class CategoryController extends Controller
{
    public function index()
    {
        return view('templete.fashion', [
            'categories'       => Category::all(),
            'selectedCategory' => null,
            'posts'            => Post::with(['user', 'categories'])->latest()->paginate(6),
        ]);
    }

    public function show(Category $category)
    {
        return view('templete.fashion', [
            'categories'       => Category::all(),
            'selectedCategory' => $category,
            'posts'            => $category->posts()
                ->with(['user', 'categories'])
                ->latest('posts.created_at')
                ->paginate(6),
        ]);
    }

    public function crud()
    {
        $category = Category::firstOrCreate(['name' => 'business']);
        $category->update(['name' => 'sports']);
        $all = Category::all();
        $category->delete();

        dd($all);
    }
}
