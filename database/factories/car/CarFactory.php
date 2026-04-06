<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'model' => fake()->word(), // Đảm bảo có dòng này
            'description' => fake()->sentence(),
            'produced_on' => fake()->date(),
            'image' => fake()->randomElement(['car_placeholder.png', 'car_default.jpg']), // Thêm trường ảnh, bạn cần có các file này trong public/images
            'mf_id' => \App\Models\Mf::all()->random()->id,
        ];
    }
    
}
