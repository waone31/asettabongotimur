<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangPublik extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'barang_publik';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'Tahun_Perolehan',
        'Nama_Barang',
        'Sumber_Pembiyaan',
        'Jenis_Barang',
        'Kode_Barang',
        'Volume',
        'Luas_Tanah',
        'Luas_Bangunan',
        'Satuan',
        'No_Surat',
        'Status_Tanah',
        'LetakAlamat',
        'Penggunaan_Saat_Ini',
        'Nilai_Perolehan',
        'Tanggal_Perolehan',
        'KdDesa',
        'Pelaksana_Kegiatan',
        'Jabatan',
        'Pengguna_Barang',
        'Foto_Asset',
        'Link_SK',
        'Link_Dokumen',
        'Koordinat',
        'is_mappable',
        'is_bookable',
        'Kondisi',
        'kategori_slug',
    ];
}
