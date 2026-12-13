<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateOfficialRequest;
use App\Models\Bpd;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BpdController extends AbstractOfficialController
{
    protected function modelClass(): string
    {
        return Bpd::class;
    }

    protected function subDir(): string
    {
        return 'image/bpd';
    }

    protected function viewPrefix(): string
    {
        return 'admin.bpd';
    }

    protected function routePrefix(): string
    {
        return 'admin.bpd';
    }

    public function edit(Bpd $bpd): View
    {
        return $this->renderEdit($bpd);
    }

    public function update(UpdateOfficialRequest $request, Bpd $bpd): RedirectResponse
    {
        return $this->performUpdate($request, $bpd);
    }

    public function destroy(Bpd $bpd, MediaStorageService $storage): RedirectResponse
    {
        return $this->performDestroy($bpd, $storage);
    }
}
