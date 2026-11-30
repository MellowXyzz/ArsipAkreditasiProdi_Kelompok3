<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $disk = Storage::disk('public');
        $filePath = 'dummy/tes.pdf';

        if (! $disk->exists($filePath)) {
            $disk->put($filePath, $this->placeholderPdf());
        }

        $size = $disk->size($filePath);

        $documents = [
            1 => [
                ['title' => 'Dokumen Visi dan Misi Program Studi', 'type' => 'Laporan'],
                ['title' => 'Surat Keputusan Penetapan Visi dan Misi', 'type' => 'SK'],
                ['title' => 'Dokumen Rencana Strategis Program Studi', 'type' => 'Laporan'],
                ['title' => 'SOP Penyusunan dan Evaluasi Visi Misi', 'type' => 'SOP'],
            ],

            2 => [
                ['title' => 'Struktur Organisasi Program Studi', 'type' => 'Daftar'],
                ['title' => 'Surat Keputusan Pengangkatan Ketua Program Studi', 'type' => 'SK'],
                ['title' => 'Laporan Evaluasi Tata Kelola Program Studi', 'type' => 'Laporan'],
                ['title' => 'SOP Pelaksanaan Kerja Sama', 'type' => 'SOP'],
            ],

            3 => [
                ['title' => 'Data Jumlah Mahasiswa Program Studi', 'type' => 'Daftar'],
                ['title' => 'Laporan Penerimaan Mahasiswa Baru', 'type' => 'Laporan'],
                ['title' => 'Dokumen Prestasi dan Kegiatan Mahasiswa', 'type' => 'Laporan'],
                ['title' => 'SOP Layanan Kemahasiswaan', 'type' => 'SOP'],
            ],

            4 => [
                ['title' => 'Daftar Dosen dan Tenaga Kependidikan', 'type' => 'Daftar'],
                ['title' => 'Surat Keputusan Pengangkatan Dosen', 'type' => 'SK'],
                ['title' => 'Laporan Kinerja Dosen', 'type' => 'Laporan'],
                ['title' => 'Dokumen Pengembangan Kompetensi Dosen', 'type' => 'Laporan'],
            ],

            5 => [
                ['title' => 'Laporan Pengelolaan Keuangan Program Studi', 'type' => 'Laporan'],
                ['title' => 'Daftar Inventaris Sarana dan Prasarana', 'type' => 'Daftar'],
                ['title' => 'Dokumen Anggaran Program Studi', 'type' => 'Laporan'],
                ['title' => 'SOP Pengelolaan Sarana dan Prasarana', 'type' => 'SOP'],
            ],

            6 => [
                ['title' => 'Dokumen Kurikulum Program Studi', 'type' => 'Laporan'],
                ['title' => 'Daftar Rencana Pembelajaran Semester (RPS)', 'type' => 'Daftar'],
                ['title' => 'Laporan Evaluasi Proses Pembelajaran', 'type' => 'Laporan'],
                ['title' => 'SOP Pelaksanaan Kegiatan Akademik', 'type' => 'SOP'],
            ],

            7 => [
                ['title' => 'Laporan Penelitian Dosen', 'type' => 'Laporan'],
                ['title' => 'Daftar Publikasi Ilmiah Dosen', 'type' => 'Daftar'],
                ['title' => 'Dokumen Hibah dan Pendanaan Penelitian', 'type' => 'Laporan'],
                ['title' => 'SOP Pelaksanaan Penelitian', 'type' => 'SOP'],
            ],

            8 => [
                ['title' => 'Laporan Pengabdian kepada Masyarakat', 'type' => 'Laporan'],
                ['title' => 'Daftar Kegiatan Pengabdian Dosen', 'type' => 'Daftar'],
                ['title' => 'Dokumen Kerja Sama Kegiatan Pengabdian', 'type' => 'Laporan'],
                ['title' => 'SOP Pelaksanaan Pengabdian kepada Masyarakat', 'type' => 'SOP'],
            ],

            9 => [
                ['title' => 'Laporan Capaian Pembelajaran Lulusan', 'type' => 'Laporan'],
                ['title' => 'Data Tracer Study Alumni', 'type' => 'Daftar'],
                ['title' => 'Daftar Prestasi dan Luaran Mahasiswa', 'type' => 'Daftar'],
                ['title' => 'Laporan Kinerja dan Capaian Tridharma', 'type' => 'Laporan'],
            ],
        ];

        foreach (Criterion::all() as $criterion) {
            $criterionDocuments = $documents[$criterion->number] ?? [];

            foreach ($criterionDocuments as $i => $document) {
                $criterion->documents()->updateOrCreate(
                    ['title' => $document['title']],
                    [
                        'description' => 'Dokumen pendukung akreditasi untuk Kriteria '
                            . $criterion->number . ': ' . $criterion->name . '.',
                        'type' => $document['type'],
                        'year' => 2026 - ($i % 2),
                        'file_path' => $filePath,
                        'file_size' => $size,
                    ],
                );
            }
        }
    }

    private function placeholderPdf(): string
    {
        $stream = "BT /F1 16 Tf 36 90 Td (Contoh dokumen seed) Tj ET\n";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 144] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}endstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n{$object}\nendobj\n";
        }

        $crossReferenceOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";

        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf . "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$crossReferenceOffset}\n%%EOF";
    }
}