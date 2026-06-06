<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['comments', 'tags'])
            ->withCount(['comments'])
            ->get();

        $query = Post::with('tags')->withCount('comments');

        // 2. もしURLに「tag」というデータが含まれていたら、絞り込みを発動！
        if ($request->has('tag')) {
            $tagName = $request->tag;

            // さっき勉強した、子テーブル（tags）を見に行く関数です！
            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }

        // 3. 最後に最新順（latest）にして、データを確定（get）させる！
        $posts = $query->latest()->get();

        return view('posts.index', ['posts' => $posts]);
    }

    public function show($id)
    {
        $post = Post::with(['comments', 'tags'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }
}
