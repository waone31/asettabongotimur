<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('map_config', function (Blueprint $table) {
            $table->string('kategori_slug')->primary();
            $table->string('nama_kategori');
            $table->string('warna_hex', 7);
            $table->string('icon_name', 50)->default('box');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_config');
    }
};