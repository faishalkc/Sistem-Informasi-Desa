<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateOfficialRequest;
use App\Models\Linmas;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LinmasController extends AbstractOfficialController
{
    protected function modelClass(): string
    {
        return Linmas::class;
    }

    protected function subDir(): string
    {
        return 'image/linmas';
    }

    protected function viewPrefix(): string
    {
        return 'admin.linmas';
    }

    protected function routePrefix(): string
    {
        return 'admin.linmas';
    }

    public function edit(Linmas $linmas): View
    {
        return $this->renderEdit($linmas);
    }

    public function update(UpdateOfficialRequest $request, Linmas $linmas): RedirectResponse
    {
        return $this->performUpdate($request, $linmas);
    }

    public function destroy(Linmas $linmas, MediaStorageService $storage): RedirectResponse
    {
        return $this->performDestroy($linmas, $storage);
    }
}
