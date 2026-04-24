<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post = Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => Auth::id(),
            'is_publish' => true,
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your post is now live on the platform.');
    }

    public function home()
    {
        $latestPosts = Post::query()
            ->with('author')
            ->withCount(['likes', 'comments'])
            ->where('is_publish', true)
            ->latest()
            ->take(3)
            ->get();

        return view('Home', compact('latestPosts'));
    }

    public function index()
    {
        $posts = Post::query()
            ->with('author')
            ->withCount(['likes', 'comments'])
            ->where('is_publish', true)
            ->latest()
            ->paginate(9);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_publish, 404);

        $post->load(['author', 'comments.author'])->loadCount(['likes', 'comments']);

        $hasLiked = Auth::check()
            ? $post->likes()->where('user_id', Auth::id())->exists()
            : false;

        return view('posts.show', compact('post', 'hasLiked'));
    }

    public function storeComment(Request $request, Post $post)
    {
        abort_unless($post->is_publish, 404);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        Comment::create([
            Comment::bodyColumn() => $validated['content'],
            'posts_id' => $post->id,
            'users_id' => Auth::id(),
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your comment has been added.');
    }

    public function toggleLike(Post $post)
    {
        abort_unless($post->is_publish, 404);

        $existingLike = Like::query()
            ->where('post_id', $post->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingLike) {
            $existingLike->delete();

            return redirect()
                ->route('posts.show', $post)
                ->with('success', 'You unliked this post.');
        }

        Like::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'You liked this post.');
    }
}
