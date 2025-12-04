<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PrestasiSeeder extends Seeder
{
    public function run()
    {
        // Sesuaikan dengan nama file JSON kamu
        $jsonPath = database_path('data/prestasi.json');

        if (! file_exists($jsonPath)) {
            dump("File JSON tidak ditemukan: " . $jsonPath);
            return;
        }

        $json = file_get_contents($jsonPath);
        $items = json_decode($json, true);

        if (! is_array($items)) {
            dump("Format JSON tidak valid / bukan array.");
            return;
        }

        foreach ($items as $item) {
            DB::table('prestasis')->insert([
                'kategori'          => $item['kategori']       ?? null,
                'nama'              => $item['nama']           ?? null,

                // Di file JSON namanya "judul"
                'judul_prestasi'    => $item['judul']          ?? ($item['judul_prestasi'] ?? null),

                'tingkat'           => $item['tingkat']        ?? null,
                'jurusan'           => $item['jurusan']        ?? null,
                'prodi'             => $item['prodi']          ?? null,

                // Kolom di DB string -> cast ke string
                'tahun'             => isset($item['tahun']) ? (string) $item['tahun'] : null,

                'tanggal'           => $item['tanggal']        ?? null,

                // =========================
                // HATI-HATI: ini sering array/object di JSON
                // =========================

                // linkSertifikat biasanya string / kosong
                'sertifikat'        =>
                    (isset($item['linkSertifikat']) && ! is_array($item['linkSertifikat']))
                        ? $item['linkSertifikat']
                        : null,

                // pdfSertifikat sering {} -> jadikan null saja
                'dok_sertifikat'    =>
                    (isset($item['pdfSertifikat']) && ! is_array($item['pdfSertifikat']))
                        ? $item['pdfSertifikat']
                        : null,

                // fotoPenyerahan juga biasanya object {} -> null
                'penyerahan_hadiah' =>
                    (isset($item['fotoPenyerahan']) && ! is_array($item['fotoPenyerahan']))
                        ? $item['fotoPenyerahan']
                        : null,

                'keterangan'        => $item['keterangan']     ?? null,
                'status'            => $item['status']         ?? 'Menunggu Validasi',

                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
    
}
