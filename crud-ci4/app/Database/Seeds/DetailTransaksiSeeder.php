<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DetailTransaksiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'transaksi_id' => 1,
                'barang_id'    => 1,
                'jumlah'       => 2,
                'subtotal'     => 4000
            ],
            [
                'transaksi_id' => 1,
                'barang_id'    => 2,
                'jumlah'       => 1,
                'subtotal'     => 6000
            ],
            [
                'transaksi_id' => 2,
                'barang_id'    => 1,
                'jumlah'       => 1,
                'subtotal'     => 2000
            ],
            [
                'transaksi_id' => 3,
                'barang_id'    => 3,
                'jumlah'       => 2,
                'subtotal'     => 8000
            ],
        ];

        $this->db->table('detail_transaksi')->insertBatch($data);
    
    }
}
