<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $names = [
        1 => 'Visi, Misi, Tujuan, dan Strategi',
        2 => 'Tata Pamong, Tata Kelola, dan Kerja Sama',
        3 => 'Mahasiswa',
        4 => 'Sumber Daya Manusia',
        5 => 'Keuangan, Sarana, dan Prasarana',
        6 => 'Pendidikan',
        7 => 'Penelitian',
        8 => 'Pengabdian kepada Masyarakat',
        9 => 'Luaran dan Capaian Tridharma',
    ];
    foreach ($names as $no => $name) {
        Criterion::updateOrCreate(['number' => $no], [
            'name' => $name,
            'description' => '[Deskripsi singkat kriteria '.$no.']',
        ]);
    }
}
}
