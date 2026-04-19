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
        Schema::create('mn_alat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kategori')->nullable();
            $table->string('judul',255)->nullable();
            $table->string('no_dokumen', 255)->nullable();
            $table->string('penerbit', 255)->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_riksa_terakhir')->nullable();
            $table->date('tanggal_expired')->nullable();
            $table->string('instansi_pengurus', 255)->nullable();
            $table->string('no_alat', 255)->nullable();
            $table->string('nama_alat', 255)->nullable();
            $table->string('merk', 255)->nullable();
            $table->string('diproduksi_oleh', 255)->nullable();
            $table->string('nomor_seri', 255)->nullable();
            $table->integer('tahun_pembuatan')->nullable();
            $table->string('lokasi_penempatan',255)->nullable();
            $table->string('status', 255)->nullable();
            $table->integer('reminder')->nullable();
            $table->integer('extend')->nullable();
            $table->enum('isactive', [0, 1])->default(1);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->string('user_create')->nullable();
            $table->string('user_update')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mn_alat');
    }
};
