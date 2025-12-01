<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            [
                'Kode_barang' => 'A001',
                'Nama_barang' => 'Laptop',
                'Harga' => '5000000'
            ],
            [
                'Kode_barang' => 'A002',
                'Nama_barang' => 'Mouse',
                'Harga' => '50000'

            ],
            [
                'Kode_barang' => 'A003',
                'Nama_barang' => 'Keyboard',
                'Harga' => '600000'

            ],
        ];
        foreach ($data as $item) {
          Barang::create($item)  ;
        }
    }
}
