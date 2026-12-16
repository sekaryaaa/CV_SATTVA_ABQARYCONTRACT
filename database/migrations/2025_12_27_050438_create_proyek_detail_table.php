<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyek_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proyek_id');

            $table->string('style')->nullable();
            $table->string('ukuran_tanah')->nullable();
            $table->string('luas_bangunan')->nullable();

            $table->integer('jumlah_kamar_tidur')->nullable();
            $table->integer('jumlah_kamar_mandi')->nullable();
            $table->integer('jumlah_powder_room')->nullable();
            $table->integer('jumlah_maid_room')->nullable();
            $table->integer('jumlah_mobil')->nullable();
            $table->integer('jumlah_lantai')->nullable();

            // Tambahan Kolom Infrastruktur Fleksibel (Mencakup Taman, Kafe, Kantor)
            $table->string('daya_listrik')->nullable();
            $table->string('sumber_air')->nullable();
            $table->text('material_utama')->nullable();

            $table->text('keterangan_lain')->nullable();
            $table->timestamps();

            // Relasi Foreign Key ke tabel proyek
            $table->foreign('proyek_id')
                ->references('proyek_id')
                ->on('proyek')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek_detail');
    }
};
