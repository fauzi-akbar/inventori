<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User; // gunakan huruf besar
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User
        User::factory()->create([
            'nama'     => 'Administrator',
            'email'    => 'admin12@gmail.com',
            'role'     => '1', // super Admin atau sesuaikan aturanmu
            'status'   => 1,
            'hp'       => '08123456789',
            'password' => bcrypt('p@ssword'),
        ]);

        User::factory()->create([
            'nama'     => 'Lutfi Amarullah',
            'email'    => 'Lutfiamarullah2411@gmail.com',
            'role'     => '0', // admin?
            'status'   => 1,
            'hp'       => '083898586229',
            'password' => bcrypt('p@ssword'),
        ]);

        User::factory()->create([
            'nama'     => 'Rayhandi Pratama',
            'email'    => 'Rayhandi111@gmail.com',
            'role'     => '0', //admin
            'status'   => 1,
            'hp'       => '087898757678',
            'password' => bcrypt('p@ssword'),
        ]);  

        User::factory()->create([
            'nama'     => 'Yusuf Mulyana',
            'email'    => 'yusufmulyana111@gmail.com',
            'role'     => '3', // pemasok?
            'status'   => 1,
            'hp'       => '087898757677',
            'password' => bcrypt('p@ssword'),
        ]); 

        // Buat Kategori (pastikan id 1-7 ada sesuai ProdukSeeder)
        Kategori::insert([
            ['nama_kategori' => 'Pembersih Kaca'],         // id 1
            ['nama_kategori' => 'Anti Sumbat'],            // id 2
            ['nama_kategori' => 'Pembasmi Serangga'],      // id 3
            ['nama_kategori' => 'Pembersih Sensor'],       // id 4
            ['nama_kategori' => 'Penghilang Karat'],       // id 5
            ['nama_kategori' => 'Pembersih Kaca Lain'],    // id 6
            ['nama_kategori' => 'Anti Tungau'],            // id 7
        ]);

        // Jalankan seeder produk
        $this->call([
            ProdukSeeder::class,
        ]);
    }
}
