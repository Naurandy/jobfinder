<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('lowongan_id')->constrained();
            $table->text('deskripsi_lamaran');
            $table->string('cv_file')->nullable();
            $table->timestamps();

        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
