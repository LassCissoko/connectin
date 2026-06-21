<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user')->withCount(['likes', 'comments']);

        if ($request->filled('search')) {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        if ($request->get('sort') === 'popular') {
            $query->orderByDesc('likes_count');
        } else {
            $query->latest();
        }

        $posts = $query->paginate(10);
        $userId = Auth::id();

        $posts->getCollection()->transform(function ($post) use ($userId) {
            $post->user_liked = $post->likes()->where('user_id', $userId)->exists();
            return $post;
        });

        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'image'   => 'nullable|image|max:4096',
        ], [
            'content.required' => 'Vous ne pouvez pas publier un post vide.',
        ]);

        $post = Post::create([
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image_path = $path;
            $post->save();
        }

        $post->load('user');
        $post->loadCount(['likes', 'comments']);
        $post->user_liked = false;

        return response()->json(['message' => 'Post publié !', 'post' => $post], 201);
    }

    public function show(Post $post)
    {
        $post->load('user');
        $post->loadCount(['likes', 'comments']);
        $post->user_liked = $post->likes()->where('user_id', Auth::id())->exists();

        return response()->json($post);
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'image'   => 'nullable|image|max:4096',
        ]);

        $post->content = $validated['content'];

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            $post->image_path = $request->file('image')->store('posts', 'public');
        }

        $post->save();
        $post->load('user');
        $post->loadCount(['likes', 'comments']);
        $post->user_liked = $post->likes()->where('user_id', Auth::id())->exists();

        return response()->json(['message' => 'Post modifié !', 'post' => $post]);
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return response()->json(['message' => 'Post supprimé.']);
    }
}
