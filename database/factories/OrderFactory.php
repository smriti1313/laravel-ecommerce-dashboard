<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $statuses = ['pending', 'processing', 'completed', 'cancelled', 'refunded'];
        $status = $this->faker->randomElement($statuses);
        $subtotal = $this->faker->randomFloat(2, 10, 1000);
        $tax = $subtotal * 0.08;
        $shipping = $this->faker->randomFloat(2, 0, 50);
        $discount = $this->faker->optional(0.3)->randomFloat(2, 5, $subtotal * 0.2);
        $total = $subtotal + $tax + $shipping - ($discount ?? 0);
        
        $orderedAt = $this->faker->dateTimeBetween('-12 months', 'now');
        $completedAt = null;
        if (in_array($status, ['completed', 'refunded'])) {
            $completedAt = $this->faker->dateTimeBetween($orderedAt, 'now');
        }

        return [
            'order_number' => 'ORD-' . strtoupper($this->faker->unique()->bothify('####-####')),
            'customer_id' => Customer::factory(),
            'branch_id' => Branch::factory(),
            'status' => $status,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'discount' => $discount ?? 0,
            'total' => $total,
            'ordered_at' => $orderedAt,
            'completed_at' => $completedAt,
            'notes' => $this->faker->optional(0.2)->sentence(),
        ];
    }
}
