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
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->date('tanggal_kebutuhan')->nullable()->after('jumlah');
            $table->text('catatan')->nullable()->after('tanggal_kebutuhan');
        });
    }

    public function down()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn(['tanggal_kebutuhan', 'catatan']);
        });
    }

};
