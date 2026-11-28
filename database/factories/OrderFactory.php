<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'FLR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_phone' => '08'.fake()->numerify('##########'),
            'delivery_address' => fake()->address(),
            'delivery_date' => now()->addDays(1)->toDateString(),
            'greeting_card' => fake()->sentence(),
            'payment_method' => 'transfer_bca',
            'status' => Order::STATUS_PENDING,
            'total_amount' => 350000,
        ];
    }
}
