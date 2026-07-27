<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi')->unique();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->dateTime('tanggal_transaksi');
            $table->enum('metode_pembayaran', ['cash', 'qris']);
            $table->decimal('total_bayar', 12, 2);
            $table->decimal('nominal_bayar', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
