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
        // Tambahkan kolom user_id hanya jika belum ada
        if (!Schema::hasColumn('keluar_barangs', 'user_id')) {
            $table->unsignedBigInteger('user_id')->after('id')->nullable();
        }

        // Tambahkan foreign key hanya jika belum ada
        $table->foreign('user_id')->references('id')->on('user')->onDelete('cascade');
    });
}

};
