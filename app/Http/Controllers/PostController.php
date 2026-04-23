<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // View posts based on role
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return response()->json(Post::all()); // admin sees all posts
        }

        return response()->json($user->posts); // author sees only their own posts
    }

    // Create a post (authors only)
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'author') {
            return response()->json(['message' => 'Only authors can create posts'], 403);
        }

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => $user->id,
            'title'   => $validated['title'],
            'content' => $validated['content'],
        ]);

        return response()->json($post, 201);
    }

    // Delete a post (admins only)
    public function destroy(Post $post)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Only admins can delete posts'], 403);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}