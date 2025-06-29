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
    Schema::table('keluar_barangs', function (Blueprint $table) {
        $table->string('alamat')->after('user_id');
        $table->string('no_telp')->after('alamat');
    });
    }
};
