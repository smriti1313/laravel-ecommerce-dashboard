<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    private $categories = ['Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Books', 'Toys', 'Food & Beverage', 'Health & Beauty'];

    public function definition(): array
    {
        $category = $this->faker->randomElement($this->categories);
        $price = $this->faker->randomFloat(2, 5, 500);
        
        return [
            'name' => $this->faker->words(3, true),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####-???')),
            'description' => $this->faker->optional(0.8)->paragraph(),
            'category' => $category,
            'price' => $price,
            'cost' => $this->faker->randomFloat(2, $price * 0.3, $price * 0.7),
            'stock_quantity' => $this->faker->numberBetween(0, 1000),
            'is_active' => $this->faker->boolean(85),
        ];
    }
}
