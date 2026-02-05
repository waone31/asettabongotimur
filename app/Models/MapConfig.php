<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapConfig extends Model
{
    use HasFactory;

    protected $table = 'map_config';
    protected $primaryKey = 'kategori_slug';
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'kategori_slug',
        'nama_kategori',
        'warna_hex',
        'icon_name',
    ];
}