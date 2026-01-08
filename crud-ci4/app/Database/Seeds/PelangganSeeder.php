<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;


class PelangganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Mariadi','alamat'=>'Jl. Merpati No. 20', 'telepon'=>'0812345678'],
            ['nama' => 'Sutejo','alamat'=>'Jl. Anggrek No. 21', 'telepon'=>'0812345679'],
            ['nama' => 'Bahlil','alamat'=>'Jl. Medono No. 22', 'telepon'=>'0812345680'],
            ['nama' => 'Asih','alamat'=>'Jl. Kenaga No. 23', 'telepon'=>'0812345681'],
            ['nama' => 'Muna','alamat'=>'Jl. Teratai No. 24', 'telepon'=>'0812345682'],
        ];

        $now = Time::now('Asia/Jakarta')->toDateTimeString();
        foreach ($data as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }
        unset($row);

        $this->db->table('pelanggan')->insertBatch($data);
    }
}
