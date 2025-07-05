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
    Schema::create('purchase_orders', function (Blueprint $table) {
        $table->id();
        $table->string('kode_po');
        $table->unsignedBigInteger('produk_id');
        $table->unsignedBigInteger('user_id'); // Admin yang buat
        $table->integer('jumlah');
        $table->bigInteger('harga_satuan');
        $table->bigInteger('total_harga');
        $table->enum('status', ['menunggu', 'dikirim'])->default('menunggu');
        $table->date('tanggal_kirim')->nullable();
        $table->timestamps();

        // Relasi
        $table->foreign('produk_id')->references('id')->on('produk')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('user')->onDelete('cascade');
    });
}

};
