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
    Schema::create('proyek_karyawan', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('proyek_id');
        $table->unsignedBigInteger('karyawan_id');

        $table->foreign('proyek_id')
            ->references('proyek_id')
            ->on('proyek')
            ->onDelete('cascade');

        $table->foreign('karyawan_id')
            ->references('id')
            ->on('karyawan')
            ->onDelete('cascade');

        $table->timestamps();
    });

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyek_karyawan');
    }
};
