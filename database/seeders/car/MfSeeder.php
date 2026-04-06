<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Mảng chứa tên các hãng xe cố định
        $brands = ['HONDA', 'TOYOTA', 'MITSUBISHI', 'BMW', 'VINFAST', 'SUZUKI'];
    
        foreach ($brands as $brand) {
            // Sử dụng Query Builder để chèn dữ liệu
            \Illuminate\Support\Facades\DB::table('mfs')->insert([
                'mf_name' => $brand,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
    
}
