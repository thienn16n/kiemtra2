<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class FoodSeeder extends Seeder  // ← phải có tên class
{
    /**
     * Run the database seeds.
     */
    public function run()  // ← phương thức run() phải nằm TRONG class
    {
        $faker = Faker::create();

        $categories = ['Hoa quả', 'Thực phẩm hữu cơ', 'Thực phẩm khô', 'Sản phẩm nổi bật'];

        for ($i = 0; $i < 10; $i++) {
            DB::table('t_food')->insert([
                'name' => $faker->word,
                'description' => $faker->sentence,
                'price' => $faker->numberBetween(10000, 100000),
                'image' => 'default.jpg',
                'category' => $categories[array_rand($categories)],
                'quantity' => $faker->numberBetween(1, 50),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}