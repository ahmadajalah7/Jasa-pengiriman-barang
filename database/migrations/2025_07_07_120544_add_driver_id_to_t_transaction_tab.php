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
       Schema::table('t_transaction_tab', function (Blueprint $table) {
    $table->unsignedBigInteger('driver_id')->nullable()->after('users_tab_id');
    $table->foreign('driver_id')->references('id')->on('users')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_transaction_tab', function (Blueprint $table) {
            //
        });
    }
};
