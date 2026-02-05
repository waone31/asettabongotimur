<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomepageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            [
                'key_name' => 'misi',
                'content_value' => '<p></p>',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'visi',
                'content_value' => '<p></p>',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'heroSectionConfig',
                'content_value' => '{"backgroundUrl":"","welcomeText":"Website ini menyajikan informasi data aset Desa Tabongo Timur secara terbuka, akurat, dan terbarui sebagai wujud transparansi serta akuntabilitas pengelolaan aset desa.","title":""}',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'identitas_desa',
                'content_value' => '{"nama_desa":"TABONGO TIMUR","alamat":"","nama_kepala_desa":"Hariyanto N. Ismail, S.Pd.I"}',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'logo_desa',
                'content_value' => '{"url":"/api/files/logo-desa.jpg","alt_text":"Logo Desa"}',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'publicPageSettings',
                'content_value' => '{"menus":[{"id":"beranda","name":"Beranda","path":"/","visible":true,"icon":"bi-house-door"},{"id":"katalog","name":"Daftar Barang","path":"/katalog","visible":true,"icon":"bi-grid"},{"id":"peta-lokasi","name":"Peta Lokasi","path":"/peta","visible":true,"icon":"bi-map"},{"id":"booking","name":"Booking/Pinjam","path":"/booking","visible":true,"icon":"bi-cart-check"},{"id":"lapor","name":"Lapor Aset","path":"/lapor","visible":true,"icon":"bi-chat-square-dots"},{"id":"regulasi","name":"E-Regulasi","path":"/regulasi","visible":true,"icon":"bi-file-text"},{"id":"pengumuman-list","name":"Pengumuman & Berita","path":"/pengumuman","visible":true,"icon":"bi-megaphone"},{"id":"unduh","name":"Unduh","path":"/unduh","visible":true,"icon":"bi-download"}]}',
                'updated_at' => Carbon::now(),
            ],
            [
                'key_name' => 'assetSummarySettings',
                'content_value' => '[{"id":"total_barang_publik","label":"Total Barang Publik","visible":true,"order":1},{"id":"total_nilai_aset","label":"Total Nilai Aset","visible":true,"order":2},{"id":"aset_tahun_terakhir","label":"Aset Tahun Terakhir","visible":true,"order":3}]',
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($contents as $content) {
            DB::table('homepage_content')->updateOrInsert(
                ['key_name' => $content['key_name']],
                $content
            );
        }
    }
}
