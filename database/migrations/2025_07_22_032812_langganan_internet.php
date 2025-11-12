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
        Schema::create('langganan_internet', function (Blueprint $table) {
            $table->Increments('id');
            $table->integer('id_pelanggan');
            $table->text('id_paket');
            $table->text('tgl_mulai');
            $table->text('tgl_berakhir');
            $table->text('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langganan_internet');
    }
};
