<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\SavedPost;
use App\Models\User;
use App\Models\VisitorPost;
use App\PostStatusEnum;
use App\Services\PaginationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $page = $request->query('page', 1);

        $postsCount = Post::where('status', PostStatusEnum::PUBLISHED)->count();
        $paginator = new PaginationService($page, $postsCount);

        $posts = Post::where('status', PostStatusEnum::PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->limit($paginator->getPerPage())
            ->offset($paginator->getOffset())->get();

        return view('posts.index', ['posts' => $posts, 'paginator' => $paginator]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void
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

        $isSaved = SavedPost::where('post_id', $post->id)->where('user_id', Auth::id())->exists();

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
        return view('pages.posts.show', ['post' => $post, 'isSaved' => $isSaved]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): void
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

    /**
     * Toggle the saved state of a post for the current user or visitor.
     * POST /posts/{post:slug}/toggle-saved
     */
    public function toggleSaved(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        $user = Auth::user();

        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $doesSaved = SavedPost::where('post_id', $post->id)
            ->where('user_id', $user->id)
            ->exists();

        DB::transaction(function () use ($post, $user, $doesSaved) {

            if ($doesSaved) {
                SavedPost::where('post_id', $post->id)
                    ->where('user_id', $user->id)
                    ->delete();
            } else {
                SavedPost::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                ]);
            }
        });

        return response()->json(
            ['message' => $doesSaved ? 'Post unsaved successfully.' : 'Post saved successfully.']
        );
    }

    /**
     * Set the liked state of a post for the current user.
     * POST /posts/{post:slug}/toggle-like
     */
    public function toggleLike(Request $request, string $slug): JsonResponse
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $request->validate([
            'liked' => ['required', 'boolean'],
        ]);
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $liked = $request->boolean('liked');

        if ($liked) {
            $post->likes()->firstOrCreate([
                'user_id' => $user->getAuthIdentifier(),
            ]);
        } else {
            $post->likes()
                ->where('user_id', $user->getAuthIdentifier())
                ->delete();
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $post->likes()->count(),
        ]);
    }

    public function bookmarks(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user) {
            return redirect('home');
        }

        $pageSavedPosts = $request->input('page-saved', 1);
        $pageLikedPosts = $request->input('page-liked', 1);

        $countSavedPosts = $user->savedPosts()->count();
        $paginationPosts = new PaginationService($pageSavedPosts, $countSavedPosts, 5);

        $countLikedPosts = $user->likedPosts()->count();
        $paginationLikedPosts = new PaginationService($pageLikedPosts, $countLikedPosts, 5);

        $savedPosts = $user->savedPosts()
            ->orderBy('created_at', 'desc')
            ->limit($paginationPosts->getPerPage())
            ->offset($paginationPosts->getOffset())
            ->with('post')
            ->get()
            ->pluck('post');

        $likedPosts = $user->likedPosts()
            ->orderBy('created_at', 'desc')
            ->limit($paginationLikedPosts->getPerPage())
            ->offset($paginationLikedPosts->getOffset())
            ->with('post')
            ->get()
            ->pluck('post');

        // $savedPosts = $savedPosts->slice($paginationPosts->getOffset(), $paginationPosts->getPerPage());

        // $likedPosts = $likedPosts->slice($paginationLikedPosts->getOffset(), $paginationLikedPosts->getPerPage());

        return view('posts.bookmarks', [
            'savedPosts' => $savedPosts,
            'likedPosts' => $likedPosts,
            'paginationPosts' => $paginationPosts,
            'paginationLikedPosts' => $paginationLikedPosts,
        ]);
    }

    /**
     * Set the specified post as the editor's pick.
     * PATCH /posts/{post:slug}/make-editors-pick
     */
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
