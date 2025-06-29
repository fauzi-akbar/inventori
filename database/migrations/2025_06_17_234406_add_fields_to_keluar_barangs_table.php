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
        Schema::table('keluar_barangs', function (Blueprint $table) {
            $table->integer('harga_jual')->after('jumlah');
            $table->integer('total_harga')->after('harga_jual');
        });
    }

    public function down()
    {
        Schema::table('keluar_barangs', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'harga_jual', 'total_harga']);
        });
    }
};
