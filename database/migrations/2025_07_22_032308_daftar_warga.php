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
        Schema::create('daftar_warga', function (Blueprint $table) {
            $table->Increments('id');
            $table->integer('id_warga');
            $table->text('username');
            $table->text('email');
            $table->text('password');
            $table->text('layanan_id');
            $table->text('telephone');
            $table->text('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftar_warga');
    }
};
