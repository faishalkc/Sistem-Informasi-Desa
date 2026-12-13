<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->orderByDesc('id')->paginate(5);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create', ['mudah' => false]);
    }

    public function createMudah(): View
    {
        return view('admin.posts.create', ['mudah' => true]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Post::query()->create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'category' => $validated['category'] ?? '',
            'image' => $validated['image'] ?? '',
            'time' => Carbon::now('Asia/Pontianak')->toDateString(),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'mudah' => false,
        ]);
    }

    public function editMudah(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'mudah' => true,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $validated = $request->validated();

        $post->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'category' => $validated['category'] ?? '',
            'image' => $validated['image'] ?? '',
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Data berhasil dihapus');
    }
}
