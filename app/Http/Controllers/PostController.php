<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\VisitorPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $posts = Post::all();

        return response()->json($posts);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return response()->json($post);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $slug): View
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        DB::transaction(function () use ($request, $post) {
            // Determine the visitor (either a logged-in user or a visitor identified by a cookie)
            $user = $request->user();
            $visitorKey = $request->cookie('visitor_key');
            $identifierColumn = $user ? 'user_id' : 'visitor_key';
            $value = $user ? $user->id : $visitorKey;

            // Register the visitor's view of the post
            VisitorPost::where($identifierColumn, $value)
                ->where('post_id', $post->id)
                ->firstOrCreate([
                    $identifierColumn => $value,
                    'post_id' => $post->id,
                ]);
        });

        // After registering the visitor's view, return the post view.
        return view('pages.posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return response()->json($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }

    public function makeItEditorsPick(Post $post)
    {
        DB::transaction(function () use ($post) {

            // Unset the current editor's pick before setting the new one
            Post::where('is_editors_pick', true)->update(['is_editors_pick' => false]);

            // Make the selected post the new editor's pick.
            $post->is_editors_pick = true;
            $post->save();
        });

        return response()->json($post);
    }
}
