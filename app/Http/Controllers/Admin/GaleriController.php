<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGaleriRequest;
use App\Http\Requests\Admin\UpdateGaleriRequest;
use App\Models\Galeri;
use App\Services\MediaStorageService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GaleriController extends Controller
{
    private const SUB_DIR = 'image/galery';

    public function index(): View
    {
        $items = Galeri::query()->orderByDesc('id')->paginate(6);

        return view('admin.galeri.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.galeri.create');
    }

    public function store(StoreGaleriRequest $request, MediaStorageService $storage): RedirectResponse
    {
        $file = $request->file('fileToUpload');

        if ($storage->existsOriginalName($file, self::SUB_DIR)) {
            return back()
                ->withInput()
                ->withErrors(['fileToUpload' => 'Sorry, file already exists.']);
        }

        $stored = $storage->storeOriginalName($file, self::SUB_DIR);

        $item = Galeri::query()->create([
            'name' => $request->validated('name'),
            'file_name' => $stored['file_name'],
            'file_path' => $stored['file_path'],
            'time' => Carbon::now('Asia/Pontianak')->toDateString(),
        ]);

        return redirect()
            ->route('admin.galeri.create')
            ->with('success', "The file {$item->file_name} has been uploaded.")
            ->with('uploaded_file_name', $item->file_name)
            ->with('uploaded_file_url', $item->public_url);
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.edit', ['item' => $galeri]);
    }

    public function update(UpdateGaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $galeri->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Galeri $galeri, MediaStorageService $storage): RedirectResponse
    {
        DB::transaction(function () use ($galeri, $storage): void {
            $filePath = $galeri->file_path;
            $galeriId = $galeri->id;
            $galeri->delete();

            $otherRefs = Galeri::query()
                ->where('file_path', $filePath)
                ->where('id', '<>', $galeriId)
                ->count();

            $storage->deleteSafely($filePath, self::SUB_DIR, $otherRefs);
        });

        return redirect()->route('admin.galeri.index')->with('success', 'Data berhasil dihapus');
    }
}
