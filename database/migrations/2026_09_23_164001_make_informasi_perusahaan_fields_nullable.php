<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informasi_perusahaan', function (Blueprint $table) {
            $table->string('judul')->nullable()->change();
            $table->text('deskripsi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('informasi_perusahaan', function (Blueprint $table) {
            $table->string('judul')->nullable(false)->change();
            $table->text('deskripsi')->nullable(false)->change();
        });
    }
};
