<?php

namespace Database\Factories;

use App\Models\OrderReturn;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderReturnFactory extends Factory
{
    protected $model = OrderReturn::class;

    public function definition(): array
    {
        $statuses = ['pending', 'approved', 'rejected', 'completed'];
        $reasons = ['defective', 'wrong_item', 'not_as_described', 'changed_mind', 'other'];
        $status = $this->faker->randomElement($statuses);
        $reason = $this->faker->randomElement($reasons);
        
        $returnedAt = $this->faker->dateTimeBetween('-12 months', 'now');
        $processedAt = null;
        if (in_array($status, ['approved', 'rejected', 'completed'])) {
            $processedAt = $this->faker->dateTimeBetween($returnedAt, 'now');
        }

        return [
            'return_number' => 'RET-' . strtoupper($this->faker->unique()->bothify('####-####')),
            'order_id' => Order::factory(),
            'customer_id' => Customer::factory(),
            'status' => $status,
            'reason' => $reason,
            'refund_amount' => $this->faker->randomFloat(2, 10, 500),
            'returned_at' => $returnedAt,
            'processed_at' => $processedAt,
            'notes' => $this->faker->optional(0.3)->sentence(),
        ];
    }
}
