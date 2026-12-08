<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request){
        // $posts = Post::where('is_published', 1)->orderBy('published_at', 'desc')->paginate(4);
        $query = Post::where('is_published', true);

        if($search = trim((string)$request->get('q'))){
            $query->where(function($q) use ($search){
                $q->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('published_at')->orderByDesc('created_at')->paginate(4)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post){
        abort_unless($post->is_published, 404);
        return view('posts.show', compact('post'));
    }
}
