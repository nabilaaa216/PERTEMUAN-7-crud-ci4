<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['pelanggan_id' => 2,'tanggal'=>'2025-11-24', 'total'=>0],
            ['pelanggan_id' => 2,'tanggal'=>'2025-11-30', 'total'=>0],
            ['pelanggan_id' => 1,'tanggal'=>'2025-12-02', 'total'=>0],
            ['pelanggan_id' => 3,'tanggal'=>'2025-12-13', 'total'=>0],
            ['pelanggan_id' => 1,'tanggal'=>'2025-12-25', 'total'=>0],
        ];
        $this->db->table('transaksi')->insertBatch($data);
    }
}
