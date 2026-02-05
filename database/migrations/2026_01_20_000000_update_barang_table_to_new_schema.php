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
        // To preserve existing data, we can rename the old table.
        // Schema::rename('barang', 'barang_old');

        // Or if we are sure we want to replace it, we can drop it.
        Schema::dropIfExists('barang_publik');
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('barang');


        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('nama_aset');
            $table->string('jenis_aset');
            $table->string('tahun_perolehan');
            $table->decimal('nilai_perolehan', 15, 2)->nullable();
            $table->string('lokasi_dusun')->nullable();
            $table->string('kondisi');
            $table->string('status_penggunaan');
            $table->string('asal_usul')->nullable();
            
            // Conditional Fields (can be nullable)
            $table->string('luas_tanah')->nullable();
            $table->string('status_kepemilikan')->nullable();
            $table->string('luas_bangunan')->nullable();
            $table->string('jumlah_lantai')->nullable();
            $table->string('merk')->nullable();
            $table->string('nomor_seri')->nullable();

            // Additional fields from old schema that might be useful
            $table->string('foto_asset')->nullable();
            $table->text('detail_barang')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
        // If you renamed the table in up(), you would rename it back here.
        // Schema::rename('barang_old', 'barang');
    }
};
