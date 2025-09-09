<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the published posts.
     */
    public function index()
    {
        $posts = Post::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(10);

        return view('blog.index', compact('posts'));
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post)
    {
        // Abort if the post is not published yet (and user is not an admin)
        if (is_null($post->published_at) || $post->published_at->isFuture()) {
            // A more advanced check could allow admins to preview posts
            abort(404);
        }

        return view('blog.show', compact('post'));
    }
}
