<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slogan_perusahaan', function (Blueprint $table) {
            $table->id();

            $table->string('slogan');
            $table->text('sub_slogan');
            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slogan_perusahaan');
    }
};
