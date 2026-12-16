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
        Schema::create('berandas', function (Blueprint $blueprint) {
            $blueprint->id();

            // Bagian Hero Banner Top Section
            $blueprint->string('slogan_utama'); 
            $blueprint->text('sub_slogan');    
            $blueprint->string('gambar_hero')->nullable(); 

            $blueprint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function decline(): void
    {
        Schema::dropIfExists('berandas');
    }
};
