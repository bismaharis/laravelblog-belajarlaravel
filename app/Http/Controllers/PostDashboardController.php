<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostDashboardController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.index', ['posts' => Post::with(['author', 'category'])->latest()->paginate(7)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:posts,title',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|min:20',
        ]);

        Post::create([
            'title' => $validated['title'],
            'author_id' => Auth::user()->id,
            'category_id' => $validated['category_id'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => Str::limit(strip_tags($validated['body']), 150),
            'body' => $validated['body'],
        ]);

        return redirect('/dashboard')->with('success', 'Post berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:posts,title,' . $post->id,
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
        ]);

        $post->update([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => Str::limit(strip_tags($validated['body']), 150),
            'body' => $validated['body'],
        ]);

        return redirect('/dashboard')->with('success', 'Post berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        
        $post->delete();
        
        return redirect('/dashboard')->with('success', 'Post berhasil dihapus!');

    }
}
