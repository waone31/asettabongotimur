<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'barang';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'nama_aset',
        'jenis_aset',
        'tahun_perolehan',
        'nilai_perolehan',
        'lokasi_dusun',
        'kondisi',
        'status_penggunaan',
        'asal_usul',
        'luas_tanah',
        'status_kepemilikan',
        'luas_bangunan',
        'jumlah_lantai',
        'merk',
        'nomor_seri',
        'foto_asset',
        'detail_barang',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'nilai_perolehan' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user who created the barang.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
