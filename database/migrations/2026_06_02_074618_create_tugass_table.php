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
        Schema::create('tugass', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')
                ->constrained('pengajarans')
                ->onDelete('cascade');
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->string('file', 255)->nullable();
            $table->dateTime('deadline')->nullable();
            $table->enum('status',[
                'aktif',
                'sudah_tidak_aktif'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
