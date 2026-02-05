<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppConfig extends Model
{
    use HasFactory;

    protected $table = 'app_config';
    protected $primaryKey = 'key_name';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'key_name',
        'value',
    ];
}