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
        Schema::create('t_barang_tab', function (Blueprint $table) {
            $table->id();
            $table->string('code_barang');
            $table->string('title');
            $table->unsignedBigInteger('users_tab_id');
            $table->unsignedTinyInteger('m_category_tab_id');
            $table->string('notes')->nullable();
            $table->string('file_barang')->nullable(); // kolom baru untuk upload file
            $table->decimal('berat', 8, 2)->nullable();
            $table->string('asal')->nullable();
            $table->string('tujuan')->nullable();
            $table->integer('estimasi_tarif')->nullable();
            $table->integer('jumlah')->nullable();
            $table->string('status_pengiriman')->default('Diproses');
            $table->timestamps();

            // Foreign keys
            $table->foreign('users_tab_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('m_category_tab_id')->references('id')->on('m_category_tab')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_barang_tab');
    }
};
