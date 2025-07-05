<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengajuanBarangMasukTable extends Migration
{
    public function up()
    {
        Schema::create('pengajuan_barang_masuk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->unsignedBigInteger('user_id');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->decimal('total_harga', 15, 2)->nullable();
            $table->string('alamat');
            $table->string('no_telp');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_masuk');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('kode_transaksi')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('user')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengajuan_barang_masuk');
    }
}