<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $query = Post::query();

        if (is_string($category) && trim($category) !== '') {
            $query->whereRaw('LOWER(category) = ?', [mb_strtolower(trim($category))]);
        }

        if (is_string($search) && trim($search) !== '') {
            $query->where('title', 'like', '%'.trim($search).'%');
        }

        $posts = $query->orderByDesc('id')->paginate(5)->withQueryString();

        return view('public.berita-desa', [
            'posts' => $posts,
            'category' => is_string($category) && trim($category) !== '' ? trim($category) : null,
            'search' => is_string($search) ? trim($search) : '',
        ]);
    }

    public function showByQuery(Request $request): View
    {
        $id = (int) $request->query('id', 0);
        $post = Post::query()->findOrFail($id);

        return $this->show($post, $request);
    }

    public function show(Post $post, Request $request): View
    {
        return view('public.post', [
            'post' => $post,
            'search' => is_string($request->query('search')) ? trim((string) $request->query('search')) : '',
        ]);
    }
}
