<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KugiSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // 1. Tema KUGI
        // =====================
        $tema = [
            ['nama' => 'Administrasi', 'kode' => 'ADM'],
            ['nama' => 'Transportasi', 'kode' => 'TRN'],
            ['nama' => 'Hidrografi', 'kode' => 'HYD'],
            ['nama' => 'Topografi', 'kode' => 'TOP'],
            ['nama' => 'Penggunaan Lahan', 'kode' => 'LAN'],
            ['nama' => 'Batas Wilayah', 'kode' => 'BWT'],
            ['nama' => 'Geologi', 'kode' => 'GEO'],
            ['nama' => 'Kelautan', 'kode' => 'MLT'],
            ['nama' => 'Kebencanaan', 'kode' => 'BNC'],
        ];

        foreach ($tema as $t) {
            $t['created_at'] = now();
            $t['updated_at'] = now();
            DB::table('kugi_tema')->insert($t);
        }

        // =====================
        // 2. Subtema KUGI
        // =====================
        $subtema = [
            // Administrasi
            ['kugi_tema_id' => 1, 'nama' => 'Batas Desa', 'kode' => 'ADM001'],
            ['kugi_tema_id' => 1, 'nama' => 'Batas Kecamatan', 'kode' => 'ADM002'],
            ['kugi_tema_id' => 1, 'nama' => 'Batas Kabupaten', 'kode' => 'ADM003'],
            ['kugi_tema_id' => 1, 'nama' => 'Batas Provinsi', 'kode' => 'ADM004'],

            // Transportasi
            ['kugi_tema_id' => 2, 'nama' => 'Jalan', 'kode' => 'TRN001'],
            ['kugi_tema_id' => 2, 'nama' => 'Bandara', 'kode' => 'TRN002'],
            ['kugi_tema_id' => 2, 'nama' => 'Pelabuhan', 'kode' => 'TRN003'],

            // Hidrografi
            ['kugi_tema_id' => 3, 'nama' => 'Sungai', 'kode' => 'HYD001'],
            ['kugi_tema_id' => 3, 'nama' => 'Danau', 'kode' => 'HYD002'],
            ['kugi_tema_id' => 3, 'nama' => 'Waduk', 'kode' => 'HYD003'],

            // Penggunaan Lahan
            ['kugi_tema_id' => 5, 'nama' => 'Sawah', 'kode' => 'LAN001'],
            ['kugi_tema_id' => 5, 'nama' => 'Permukiman', 'kode' => 'LAN002'],
            ['kugi_tema_id' => 5, 'nama' => 'Hutan', 'kode' => 'LAN003'],
        ];

        foreach ($subtema as $s) {
            $s['created_at'] = now();
            $s['updated_at'] = now();
            DB::table('kugi_subtema')->insert($s);
        }

        // =====================
        // 3. Unsur KUGI
        // =====================
        $unsur = [
            // Batas Desa
            ['kugi_subtema_id' => 1, 'nama' => 'Adm Desa', 'kode' => 'ADM00101', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'luas'])],
            // Batas Kecamatan
            ['kugi_subtema_id' => 2, 'nama' => 'Adm Kecamatan', 'kode' => 'ADM00201', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'luas'])],
            // Batas Kabupaten
            ['kugi_subtema_id' => 3, 'nama' => 'Adm Kabupaten', 'kode' => 'ADM00301', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'luas'])],
            // Batas Provinsi
            ['kugi_subtema_id' => 4, 'nama' => 'Adm Provinsi', 'kode' => 'ADM00401', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'luas'])],

            // Jalan
            ['kugi_subtema_id' => 5, 'nama' => 'Jalan Nasional', 'kode' => 'TRN00101', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'tipe', 'panjang'])],
            ['kugi_subtema_id' => 5, 'nama' => 'Jalan Provinsi', 'kode' => 'TRN00102', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'tipe', 'panjang'])],

            // Bandara
            ['kugi_subtema_id' => 6, 'nama' => 'Bandara', 'kode' => 'TRN00201', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'kode_iata'])],

            // Sungai
            ['kugi_subtema_id' => 8, 'nama' => 'Sungai Induk', 'kode' => 'HYD00101', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'panjang'])],
            ['kugi_subtema_id' => 8, 'nama' => 'Sungai Anak', 'kode' => 'HYD00102', 'tipe_data' => 'vector', 'atribut_standar' => json_encode(['id', 'nama', 'panjang'])],
        ];

        foreach ($unsur as $u) {
            $u['created_at'] = now();
            $u['updated_at'] = now();
            DB::table('kugi_unsur')->insert($u);
        }
    }
}