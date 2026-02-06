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
        Schema::create('nilai', function (Blueprint $table) {
            $table->id('id_nilai');
            // $table->unsignedInteger('id_siswa');
            // $table->foreignId('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade')

            // cara ke 2     
            $table->foreignId('id_siswa')-> constrained('siswa', 'id_siswa')->cascadeOnDelete();
            $table->integer('nilai');
            $table->string('mapel');
            $table->timestamps();



            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
