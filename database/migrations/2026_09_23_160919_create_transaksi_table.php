<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('kasir_id', 10);
            $table->foreign('kasir_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unsignedInteger('total');
            $table->string('metode_pembayaran', 10)->default('tunai');
            $table->unsignedInteger('uang_diterima');
            $table->unsignedInteger('kembalian');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};