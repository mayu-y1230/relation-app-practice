<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('tags')->withCount('comments');

        if ($request->has('tag')) {
            $query = $query->whereHas('tags', function ($q) use ($request) {
            $q->where('name', $request->tag);
            });
        }
        
        $posts = $query->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::with(['comments', 'tags'])->findOrFail($id);

        return view('posts.show', compact('post'));
    }
}
