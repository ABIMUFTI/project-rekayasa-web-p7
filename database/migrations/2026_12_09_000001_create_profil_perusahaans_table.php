<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha', 100);
            $table->string('tagline', 150)->nullable();
            $table->text('tentang');
            $table->string('alamat', 255);
            $table->string('telepon', 20);
            $table->string('email', 100)->nullable();
            $table->string('jam_buka', 100)->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaans');
    }
};
