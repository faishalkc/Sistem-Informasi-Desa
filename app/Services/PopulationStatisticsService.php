<?php

namespace App\Services;

use App\Models\Penduduk;

class PopulationStatisticsService
{
    public const EDUCATION_LEVELS = [
        'SD',
        'SMP',
        'SMA',
        'Perguruan Tinggi',
        'Lainnya',
    ];

    /**
     * Aggregate population totals and percentages by gender and education level.
     *
     * @return array<string, mixed>
     */
    public function getSummary(): array
    {
        $rows = Penduduk::query()->get();

        $totalLakiLaki = (int) $rows->where('jenis_kelamin', 'Laki-laki')->sum('jumlah');
        $totalPerempuan = (int) $rows->where('jenis_kelamin', 'Perempuan')->sum('jumlah');
        $totalPenduduk = $totalLakiLaki + $totalPerempuan;

        $educationTotals = [];
        foreach (self::EDUCATION_LEVELS as $level) {
            $educationTotals[$level] = (int) $rows->where('tingkat_pendidikan', $level)->sum('jumlah');
        }

        $totalPendidikan = array_sum($educationTotals);

        $educationPercentages = [];
        foreach ($educationTotals as $level => $count) {
            $educationPercentages[$level] = $this->percentage($count, $totalPendidikan);
        }

        return [
            'total_laki_laki' => $totalLakiLaki,
            'total_perempuan' => $totalPerempuan,
            'total_penduduk' => $totalPenduduk,
            'persentase_laki_laki' => $this->percentage($totalLakiLaki, $totalPenduduk),
            'persentase_perempuan' => $this->percentage($totalPerempuan, $totalPenduduk),
            'total_sd' => $educationTotals['SD'],
            'total_smp' => $educationTotals['SMP'],
            'total_sma' => $educationTotals['SMA'],
            'total_perguruan_tinggi' => $educationTotals['Perguruan Tinggi'],
            'total_lainnya' => $educationTotals['Lainnya'],
            'total_tingkat_pendidikan' => $totalPendidikan,
            'pendidikan' => $educationTotals,
            'pendidikan_persentase' => $educationPercentages,
        ];
    }

    private function percentage(int $part, int $total): float
    {
        if ($total <= 0) {
            return 0.0;
        }

        return round(($part / $total) * 100, 2);
    }
}
