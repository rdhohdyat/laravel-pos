<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'category_id' => Category::factory(),
            'name' => $this->faker->words(3, true),
            'sku' => 'SKU-' . $this->faker->unique()->numberBetween(100000, 999999),
            'barcode' => $this->faker->optional()->ean13,
            'purchase_price' => $this->faker->numberBetween(5000, 20000),
            'selling_price' => $this->faker->numberBetween(25000, 50000),
            'stock' => $this->faker->numberBetween(1, 100),
            'image' => null,
            'status' => 'Active',
        ];
    }
}
