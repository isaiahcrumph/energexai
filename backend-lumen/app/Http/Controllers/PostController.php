<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class PostController extends Controller
{
    public function index()
    {
        $key = 'posts:all';
        if ($cached = Redis::get($key)) {
            return response($cached, 200)->header('Content-Type', 'application/json');
        }
        $posts = Post::orderBy('id', 'desc')->get();
        Redis::setex($key, 60, $posts->toJson());
        return response()->json($posts);
    }

    public function show($id)
    {
        $key = "posts:$id";
        if ($cached = Redis::get($key)) {
            return response($cached, 200)->header('Content-Type', 'application/json');
        }
        $post = Post::findOrFail((int)$id);
        Redis::setex($key, 60, $post->toJson());
        return response()->json($post);
    }

    public function store(Request $req)
    {
        $this->validate($req, [
            'title' => 'required',
            'content' => 'required',
        ]);

        $user = $req->attributes->get('user');
        $post = Post::create([
            'title' => $req->input('title'),
            'content' => $req->input('content'),
            'user_id' => $user->id,
        ]);

        // bust caches
        Redis::del('posts:all');
        Redis::del("posts:{$post->id}");

        return response()->json($post, 201);
    }
}
