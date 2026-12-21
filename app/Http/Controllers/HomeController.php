<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    //
    public function index()
    {
        $latestPost = Post::latest()->first();

        $editorsPick = Post::where('is_editors_pick', true)->first();

        if (! $editorsPick) {
            $editorsPick = $latestPost;
        }

        $topPosts = Post::withCount('visitors')->orderBy('visitors_count', 'desc')->get()->take(3);

        $moreLikes = Post::withCount('likes')->orderBy('likes_count', 'desc')->get()->take(3);

        $highlightedPosts = collect([$topPosts, $moreLikes])->flatten()->unique('id');

        return view('pages.home', compact('latestPost', 'editorsPick', 'highlightedPosts'));
    }
}
