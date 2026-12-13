<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLembagaRequest;
use App\Http\Requests\Admin\UpdateLembagaRequest;
use App\Models\Lembaga;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LembagaController extends Controller
{
    public function index(): View
    {
        $lembagaItems = Lembaga::query()->orderByDesc('id')->paginate(5);

        return view('admin.lembaga.index', compact('lembagaItems'));
    }

    public function create(): View
    {
        return view('admin.lembaga.create');
    }

    public function store(StoreLembagaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Lembaga::query()->create([
            'kantor' => $validated['kantor'],
            'singkatan' => $validated['singkatan'] ?? '',
            'alamat' => $validated['alamat'] ?? '',
            'logo' => $validated['logo'] ?? '',
        ]);

        return redirect()->route('admin.lembaga.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Lembaga $lembaga): View
    {
        return view('admin.lembaga.edit', compact('lembaga'));
    }

    public function update(UpdateLembagaRequest $request, Lembaga $lembaga): RedirectResponse
    {
        $validated = $request->validated();

        $lembaga->update([
            'kantor' => $validated['kantor'],
            'singkatan' => $validated['singkatan'] ?? '',
            'alamat' => $validated['alamat'] ?? '',
            'logo' => $validated['logo'] ?? '',
        ]);

        return redirect()->route('admin.lembaga.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Lembaga $lembaga): RedirectResponse
    {
        $lembaga->delete();

        return redirect()->route('admin.lembaga.index')->with('success', 'Data berhasil dihapus');
    }
}
