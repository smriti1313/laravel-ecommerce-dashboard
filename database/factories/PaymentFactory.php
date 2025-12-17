<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $methods = ['credit_card', 'debit_card', 'paypal', 'cash', 'bank_transfer'];
        $statuses = ['pending', 'completed', 'failed', 'refunded'];
        $method = $this->faker->randomElement($methods);
        $status = $this->faker->randomElement($statuses);
        
        $paidAt = null;
        if (in_array($status, ['completed', 'refunded'])) {
            $paidAt = $this->faker->dateTimeBetween('-12 months', 'now');
        }

        return [
            'order_id' => Order::factory(),
            'transaction_id' => 'TXN-' . strtoupper($this->faker->unique()->bothify('####-####-####')),
            'method' => $method,
            'status' => $status,
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'paid_at' => $paidAt,
            'notes' => $this->faker->optional(0.1)->sentence(),
        ];
    }
}
