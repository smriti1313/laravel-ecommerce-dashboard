<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        $cities = ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'San Jose'];
        $states = ['NY', 'CA', 'IL', 'TX', 'AZ', 'PA', 'TX', 'CA', 'TX', 'CA'];
        
        $cityIndex = $this->faker->numberBetween(0, 9);
        $city = $cities[$cityIndex];
        $state = $states[$cityIndex];
        
        return [
            'name' => $this->faker->company() . ' Branch',
            'code' => 'BR' . str_pad($this->faker->unique()->numberBetween(1, 100), 3, '0', STR_PAD_LEFT),
            'address' => $this->faker->streetAddress(),
            'city' => $city,
            'state' => $state,
            'zip_code' => $this->faker->postcode(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->companyEmail(),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}
