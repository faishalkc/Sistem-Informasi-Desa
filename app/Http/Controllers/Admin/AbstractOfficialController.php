<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOfficialRequest;
use App\Http\Requests\Admin\UpdateOfficialRequest;
use App\Services\MediaStorageService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

abstract class AbstractOfficialController extends Controller
{
    /**
     * @return class-string<Model>
     */
    abstract protected function modelClass(): string;

    abstract protected function subDir(): string;

    abstract protected function viewPrefix(): string;

    abstract protected function routePrefix(): string;

    public function index(): View
    {
        $model = $this->modelClass();
        $items = $model::query()->orderByDesc('id')->paginate(5);

        return view($this->viewPrefix().'.index', compact('items'));
    }

    public function create(): View
    {
        return view($this->viewPrefix().'.create');
    }

    public function store(StoreOfficialRequest $request, MediaStorageService $storage): RedirectResponse
    {
        $file = $request->file('fileToUpload');
        $subDir = $this->subDir();

        if ($storage->existsOriginalName($file, $subDir)) {
            return back()
                ->withInput()
                ->withErrors(['fileToUpload' => 'Sorry, file already exists.']);
        }

        $stored = $storage->storeOriginalName($file, $subDir);
        $model = $this->modelClass();
        $validated = $request->validated();

        $item = $model::query()->create([
            'name' => $validated['name'],
            'jabatan' => $validated['jabatan'] ?? '',
            'file_name' => $stored['file_name'],
            'file_path' => $stored['file_path'],
            'time' => Carbon::now('Asia/Pontianak')->toDateString(),
        ]);

        return redirect()
            ->route($this->routePrefix().'.create')
            ->with('success', "The file {$item->file_name} has been uploaded.")
            ->with('uploaded_file_name', $item->file_name)
            ->with('uploaded_file_url', $item->public_url);
    }

    protected function renderEdit(Model $item): View
    {
        return view($this->viewPrefix().'.edit', compact('item'));
    }

    protected function performUpdate(UpdateOfficialRequest $request, Model $item): RedirectResponse
    {
        $validated = $request->validated();

        $item->update([
            'name' => $validated['name'],
            'jabatan' => $validated['jabatan'] ?? '',
        ]);

        return redirect()->route($this->routePrefix().'.index')->with('success', 'Data berhasil disimpan');
    }

    protected function performDestroy(Model $item, MediaStorageService $storage): RedirectResponse
    {
        $model = $this->modelClass();
        $subDir = $this->subDir();

        DB::transaction(function () use ($item, $model, $subDir, $storage): void {
            $filePath = (string) $item->getAttribute('file_path');
            $itemId = $item->getKey();
            $item->delete();

            $otherRefs = $model::query()
                ->where('file_path', $filePath)
                ->where('id', '<>', $itemId)
                ->count();

            $storage->deleteSafely($filePath, $subDir, $otherRefs);
        });

        return redirect()->route($this->routePrefix().'.index')->with('success', 'Data berhasil dihapus');
    }
}
