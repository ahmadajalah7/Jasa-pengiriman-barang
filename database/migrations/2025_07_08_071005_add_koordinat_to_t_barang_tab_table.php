<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('t_barang_tab', function (Blueprint $table) {
        $table->decimal('asal_latitude', 10, 7)->nullable()->after('asal');
        $table->decimal('asal_longitude', 10, 7)->nullable()->after('asal_latitude');
        $table->decimal('tujuan_latitude', 10, 7)->nullable()->after('tujuan');
        $table->decimal('tujuan_longitude', 10, 7)->nullable()->after('tujuan_latitude');
    });
}

public function down()
{
    Schema::table('t_barang_tab', function (Blueprint $table) {
        $table->dropColumn(['asal_latitude', 'asal_longitude', 'tujuan_latitude', 'tujuan_longitude']);
    });
}
};
