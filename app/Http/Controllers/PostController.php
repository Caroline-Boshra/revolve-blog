<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(6);

        return view('templete.post-image', compact('posts'));
    }

   public function show(Post $post)
    {
        return view('templete.blog-single', compact('post'));
    }

    public function crud()
    {

        // Post::create(
        //     ['title' => 'Post1', 'content' => 'This is a new post.', 'image' => 'assets\images\news\f1.jpg'],

        // );
        // Post::create(
        //     ['title' => 'Post2', 'content' => 'This is a new post.', 'image' => 'assets\images\news\f2.jpg'],

        // );
        // Post::create(
        //     ['title' => 'Post3', 'content' => 'This is a new post.', 'image' => 'assets\images\news\f3.jpg'],

        // );

        // Post::where('id', 2)->update(['content' => 'Updated Post2']);
        // Post::where('id', 3)->delete();
        $posts = Post::all();
        dd($posts);
    }
}
