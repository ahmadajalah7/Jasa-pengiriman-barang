<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_transaction_tab', function (Blueprint $table) {
            $table->id();

            // Relasi ke barang dan user
            $table->unsignedBigInteger('t_barang_tab_id');
            $table->unsignedBigInteger('users_tab_id');
            $table->string('no_polisi')->nullable();

            // Status dan info transaksi
            $table->unsignedTinyInteger('m_status_tab_id');
            $table->string('status_ref');
            $table->boolean('status_active')->default(1);
            $table->text('notes')->nullable();

            // Metode & status pembayaran
            $table->enum('metode_pembayaran', ['Transfer Bank', 'E-Wallet', 'COD'])->nullable();
            $table->enum('status_pembayaran', ['Belum Dibayar', 'Menunggu Verifikasi', 'Sudah Dibayar'])->default('Belum Dibayar');

            // Upload bukti pembayaran
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_verifikasi', ['Belum Diverifikasi', 'Terverifikasi'])->default('Belum Diverifikasi');

            // Bukti pengiriman (resi, foto, dll)
            $table->string('bukti_pengiriman')->nullable();

            // Status tampil pelanggan
            $table->boolean('status_pelanggan')->default(true);

            $table->timestamps();

            // Foreign key relations
            $table->foreign('t_barang_tab_id')->references('id')->on('t_barang_tab')->onDelete('cascade');
            $table->foreign('users_tab_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('m_status_tab_id')->references('id')->on('m_status_tab')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_transaction_tab');
    }
};
