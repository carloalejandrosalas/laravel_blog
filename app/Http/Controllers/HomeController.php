<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\PostStatusEnum;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    //
    public function index()
    {
        $latestPost = Post::where('status', PostStatusEnum::PUBLISHED)->latest()->first();

        $editorsPick = Post::where('editors_pick', true)->where('status', PostStatusEnum::PUBLISHED)->first();

        if (! $editorsPick) {
            $editorsPick = $latestPost;
        }

        $highlightedPostIds = Cache::remember('highlightedPostIds', 1800, function () {
            $topPosts = Post::where('status', PostStatusEnum::PUBLISHED)->withCount('visitors')
                ->orderBy('visitors_count', 'desc')->limit(3)->get();

            $moreLikes = Post::withCount('likes')->where('status', PostStatusEnum::PUBLISHED)
                ->where('likes_count', '>', 0)
                ->orderBy('likes_count', 'desc')
                ->limit(3)
                ->pluck('id');

            return collect([$topPosts, $moreLikes])->flatten()->pluck('id')->unique()->values()->all();
        });

        $highlightedPosts = Post::whereIn('id', $highlightedPostIds)->get();

        return view('pages.home', ['latestPost' => $latestPost, 'editorsPick' => $editorsPick, 'highlightedPosts' => $highlightedPosts]);
    }
}
