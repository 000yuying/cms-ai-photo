<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => [
                'zh_TW' => $this->faker->words(3, true),
                'en' => $this->faker->words(3, true),
            ],
            'seo_description' => [
                'zh_TW' => $this->faker->sentence(),
                'en' => $this->faker->sentence(),
            ],
            'image_path' => 'products/' . $this->faker->uuid() . '.jpg',
        ];
    }
}
