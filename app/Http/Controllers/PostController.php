<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Home
    public function home()
    {
        return view('templete.index', [
            'sliderPosts' => Post::with('categories')->latest()->take(5)->get(),
            'posts'       => Post::with(['user', 'categories'])->latest()->paginate(8),
        ]);
    }

    public function index(Request $request)
    {
        $posts = Post::with(['user', 'categories'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                          ->orWhere('content', 'like', "%{$q}%");
                });
            })->latest()->paginate(6)->withQueryString();

        return view('templete.post-image', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['user', 'categories']);

        return view('templete.blog-single', compact('post'));
    }
}