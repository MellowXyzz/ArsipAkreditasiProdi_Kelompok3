<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $size = Storage::disk('public')->size('dummy/tes.pdf');
    $types = ['SK', 'Laporan', 'Daftar', 'SOP'];

    foreach (Criterion::all() as $criterion) {
        foreach (range(1, rand(3, 5)) as $i) {
            $criterion->documents()->create([
                'title'       => "Dokumen {$i} Kriteria {$criterion->number} (DATA DUMMY)",
                'description' => 'Dokumen contoh untuk keperluan tampilan.',
                'type'        => $types[$i % 4],
                'year'        => 2026 - ($i % 2),
                'file_path'   => 'dummy/tes.pdf',
                'file_size'   => $size,
            ]);
        }
    }
}
}
