<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->orderByDesc('id')->paginate(5);

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('admin.pages.create', ['mudah' => false]);
    }

    public function createMudah(): View
    {
        return view('admin.pages.create', ['mudah' => true]);
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Page::query()->create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'time' => Carbon::now('Asia/Pontianak'),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'mudah' => false,
        ]);
    }

    public function editMudah(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'mudah' => true,
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $validated = $request->validated();

        $page->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->isProtected()) {
            abort(403, 'Halaman utama tidak dapat dihapus.');
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Data berhasil dihapus');
    }
}
