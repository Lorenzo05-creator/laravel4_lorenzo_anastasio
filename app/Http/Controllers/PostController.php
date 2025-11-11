<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function home()
    {
        $latest = Post::latest()->take(3)->get();
        return view('home', compact('latest'));
    }

    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }
}


