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
        Schema::create('m_category_tab', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('title');
            $table->tinyInteger('isActive')->default(1)->comment('1 = aktif, 0 = tidak aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_category_tab');
    }
};
