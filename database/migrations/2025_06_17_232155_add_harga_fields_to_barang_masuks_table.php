<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHargaFieldsToBarangMasuksTable extends Migration
{
    public function up()
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->integer('harga_satuan')->after('jumlah');
            $table->integer('total_harga')->after('harga_satuan');
        });
    }

    public function down()
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropColumn('harga_satuan');
            $table->dropColumn('total_harga');
        });
    }
}