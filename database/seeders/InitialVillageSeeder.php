<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Page;
use App\Models\Penduduk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialVillageSeeder extends Seeder
{
    /**
     * Seed baseline records for fresh installations without duplicating existing data.
     */
    public function run(): void
    {
        if (Admin::query()->count() === 0) {
            Admin::query()->create([
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('admin'),
            ]);
        }

        $corePages = [
            1 => 'Tentang Kami',
            2 => 'Visi dan Misi',
            3 => 'Sejarah',
            4 => 'Geografis Desa',
            5 => 'Demografi Desa',
        ];

        foreach ($corePages as $id => $title) {
            Page::query()->firstOrCreate(
                ['id' => $id],
                ['title' => $title, 'content' => '<p>'.$title.' Desa Punggur Kecil.</p>', 'time' => now()]
            );
        }

        $genders = ['Laki-laki', 'Perempuan'];
        $levels = ['SD', 'SMP', 'SMA', 'Perguruan Tinggi', 'Lainnya'];

        foreach ($genders as $gender) {
            foreach ($levels as $level) {
                Penduduk::query()->firstOrCreate(
                    [
                        'jenis_kelamin' => $gender,
                        'tingkat_pendidikan' => $level,
                    ],
                    ['jumlah' => 0]
                );
            }
        }
    }
}
