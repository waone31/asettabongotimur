<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'value',
    ];

    /**
     * Get the barangs where this attribute is used as kondisi.
     */
    public function barangsAsKondisi()
    {
        return $this->hasMany(Barang::class, 'kondisi_id');
    }

    /**
     * Get the barangs where this attribute is used as satuan.
     */
    public function barangsAsSatuan()
    {
        return $this->hasMany(Barang::class, 'satuan_id');
    }

    /**
     * Get the barangs where this attribute is used as sumber pembiayaan.
     */
    public function barangsAsSumberPembiayaan()
    {
        return $this->hasMany(Barang::class, 'sumber_pembiayaan_id');
    }
}