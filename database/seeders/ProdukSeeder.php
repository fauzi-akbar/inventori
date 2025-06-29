<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Support\Carbon;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $produkList = [
            [
                'nama_produk'     => 'Glass Cleaner 500 ML',
                'kategori_id'     => 1,
                'status'          => true, // ← WAJIB ADA!
                'harga'           => 25000, // harga beli dari pemasok
                'harga_jual'      => 29000, // harga jual ke customer
                'berat' => 0.5, // 500 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'Drain Opener( Anti Sumbat ) 500 ML',
                'kategori_id'     => 2,
                'status'          => true, // ← WAJIB ADA!
                'harga'           => 22000, // harga beli dari pemasok
                'harga_jual'      => 25000, // harga jual ke customer
                'berat' => 0.5, // 500 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'GST52 Insect Killer 250 ML',
                'kategori_id'     => 3,
                'status'          => true, // ← WAJIB ADA!
                'harga'           => 28000, // harga beli dari pemasok
                'harga_jual'      => 30000, // harga jual ke customer
                'berat' => 0.25, // 250 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'Mass Air Flow Sensor Cleaner 300 ML',
                'kategori_id'     => 4,
                'status'          => true, // ← WAJIB ADA!
                'harga'           => 30000, // harga beli dari pemasok
                'harga_jual'      => 35000, // harga jual ke customer
                'berat' => 0.3, // 300 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'Rust Remover 500 ML',
                'kategori_id'     => 5,
                'status'          => true, // ← WAJIB ADA!
                'harga'           => 30000, // harga beli dari pemasok
                'harga_jual'      => 34000, // harga jual ke customer
                'berat' => 0.5, // 500 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'Glass Cleaner 500 ML',
                'kategori_id'     => 6,
                'status'          => true,
                'harga'           => 20000, // harga beli dari pemasok
                'harga_jual'      => 26000, // harga jual ke customer
                'berat' => 0.5, // 500 ml ~ 0.5 kg
            ],
            [
                'nama_produk'     => 'GST52 Bed Bug Killer 250 ML',
                'kategori_id'     => 7,
                'status'          => true,
                'harga'           => 20000, // harga beli dari pemasok
                'harga_jual'      => 26000, // harga jual ke customer
                'berat' => 0.25, // 500 ml ~ 0.5 kg
            ],
            
        ];

        foreach ($produkList as $item) {
        Produk::updateOrCreate(
            ['nama_produk' => $item['nama_produk']],
            [
                'kategori_id' => $item['kategori_id'],
                'user_id'     => 1, // pastikan ada user dengan id = 1
                'status'      => $item['status'],
                'detail'      => 'Deskripsi dari ' . $item['nama_produk'],
                'harga'       => $item['harga'],
                'harga_jual'  => $item['harga_jual'],
                'stok'        => 100,
                'berat'       => $item['berat'],
                'foto'        => 'img-default.jpg',
                'updated_at'  => Carbon::now(),
                'created_at'  => Carbon::now(),
            ]
            );
        }
    }
}
