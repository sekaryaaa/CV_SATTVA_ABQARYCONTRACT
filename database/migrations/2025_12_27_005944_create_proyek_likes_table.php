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
        Schema::create('proyek_likes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('proyek_id');
        $table->string('ip_address');
        $table->timestamps();

        $table->foreign('proyek_id')
            ->references('proyek_id')
            ->on('proyek')
            ->onDelete('cascade');

        $table->unique(['proyek_id', 'ip_address']);
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyek_likes');
    }
};
