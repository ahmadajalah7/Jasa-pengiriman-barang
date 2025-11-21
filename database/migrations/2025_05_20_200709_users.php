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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique(); // Sebaiknya email dibuat unik
            $table->string('password');
            $table->string('phone')->nullable();   // Kolom phone
            $table->text('address')->nullable();   // Kolom address

            $table->unsignedTinyInteger('m_role_tab_id');
            $table->foreign('m_role_tab_id')->references('id')->on('m_role_tab')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
