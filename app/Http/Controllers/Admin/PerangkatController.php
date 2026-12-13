<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateOfficialRequest;
use App\Models\Perangkat;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerangkatController extends AbstractOfficialController
{
    protected function modelClass(): string
    {
        return Perangkat::class;
    }

    protected function subDir(): string
    {
        return 'image/pegawai';
    }

    protected function viewPrefix(): string
    {
        return 'admin.perangkat';
    }

    protected function routePrefix(): string
    {
        return 'admin.perangkat';
    }

    public function edit(Perangkat $perangkat): View
    {
        return $this->renderEdit($perangkat);
    }

    public function update(UpdateOfficialRequest $request, Perangkat $perangkat): RedirectResponse
    {
        return $this->performUpdate($request, $perangkat);
    }

    public function destroy(Perangkat $perangkat, MediaStorageService $storage): RedirectResponse
    {
        return $this->performDestroy($perangkat, $storage);
    }
}
