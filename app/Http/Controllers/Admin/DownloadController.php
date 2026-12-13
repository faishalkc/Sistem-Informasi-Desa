<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDownloadRequest;
use App\Http\Requests\Admin\UpdateDownloadRequest;
use App\Models\Download;
use App\Services\MediaStorageService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DownloadController extends Controller
{
    private const SUB_DIR = 'file';

    public function index(): View
    {
        $items = Download::query()->orderByDesc('id')->paginate(6);

        return view('admin.download.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.download.create');
    }

    public function store(StoreDownloadRequest $request, MediaStorageService $storage): RedirectResponse
    {
        $file = $request->file('fileToUpload');

        if ($storage->existsOriginalName($file, self::SUB_DIR)) {
            return back()
                ->withInput()
                ->withErrors(['fileToUpload' => 'Sorry, file already exists.']);
        }

        $stored = $storage->storeOriginalName($file, self::SUB_DIR);

        $item = Download::query()->create([
            'name' => $request->validated('name'),
            'file_name' => $stored['file_name'],
            'file_path' => $stored['file_path'],
            'time' => Carbon::now('Asia/Pontianak')->toDateString(),
        ]);

        return redirect()
            ->route('admin.download.create')
            ->with('success', "The file {$item->file_name} has been uploaded.");
    }

    public function edit(Download $download): View
    {
        return view('admin.download.edit', ['item' => $download]);
    }

    public function update(UpdateDownloadRequest $request, Download $download): RedirectResponse
    {
        $download->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->route('admin.download.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Download $download, MediaStorageService $storage): RedirectResponse
    {
        DB::transaction(function () use ($download, $storage): void {
            $filePath = $download->file_path;
            $downloadId = $download->id;
            $download->delete();

            $otherRefs = Download::query()
                ->where('file_path', $filePath)
                ->where('id', '<>', $downloadId)
                ->count();

            $storage->deleteSafely($filePath, self::SUB_DIR, $otherRefs);
        });

        return redirect()->route('admin.download.index')->with('success', 'Data berhasil dihapus');
    }
}
