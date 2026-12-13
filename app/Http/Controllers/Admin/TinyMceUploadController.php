<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TinyMceUploadRequest;
use App\Services\MediaStorageService;
use Illuminate\Http\JsonResponse;

class TinyMceUploadController extends Controller
{
    public function store(TinyMceUploadRequest $request, MediaStorageService $storage): JsonResponse
    {
        $url = $storage->storeUniqueImage($request->file('file'), 'image');

        return response()->json(['location' => $url]);
    }
}
