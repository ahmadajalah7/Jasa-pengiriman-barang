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
        Schema::create('m_code_tab', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('prefix');
            $table->integer('lenght');
            $table->integer('years');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_code_tab');
    }
};
