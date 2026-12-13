<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Services\MediaStorageService;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function index(): View
    {
        $downloads = Download::query()->orderByDesc('id')->paginate(10);

        return view('public.download', compact('downloads'));
    }

    public function file(Download $download): StreamedResponse
    {
        $relativePath = $download->relative_asset_path;
        $disk = Storage::disk(MediaStorageService::DISK);

        if ($relativePath === '' || ! $disk->exists($relativePath)) {
            abort(404);
        }

        return $disk->download($relativePath, $download->file_name);
    }
}
