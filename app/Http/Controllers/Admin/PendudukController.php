<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePendudukRequest;
use App\Models\Penduduk;
use App\Services\PopulationStatisticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendudukController extends Controller
{
    public function index(PopulationStatisticsService $populationService): View
    {
        $stats = $populationService->getSummary();

        return view('admin.penduduk.index', compact('stats'));
    }

    public function edit(): View
    {
        $lakiLaki = Penduduk::query()
            ->where('jenis_kelamin', 'Laki-laki')
            ->orderBy('id')
            ->get();

        $perempuan = Penduduk::query()
            ->where('jenis_kelamin', 'Perempuan')
            ->orderBy('id')
            ->get();

        return view('admin.penduduk.edit', compact('lakiLaki', 'perempuan'));
    }

    public function update(UpdatePendudukRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            foreach ($validated['jumlah_laki_laki'] ?? [] as $id => $jumlah) {
                Penduduk::query()
                    ->where('id', (int) $id)
                    ->where('jenis_kelamin', 'Laki-laki')
                    ->update(['jumlah' => (int) $jumlah]);
            }

            foreach ($validated['jumlah_perempuan'] ?? [] as $id => $jumlah) {
                Penduduk::query()
                    ->where('id', (int) $id)
                    ->where('jenis_kelamin', 'Perempuan')
                    ->update(['jumlah' => (int) $jumlah]);
            }
        });

        return redirect()->route('admin.penduduk.index')->with('success', 'Data berhasil disimpan');
    }
}
