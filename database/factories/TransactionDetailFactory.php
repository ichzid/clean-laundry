<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;
use App\Models\Transaction;

class TransactionDetailFactory extends Factory
{
    public function definition(): array
    {
        $service = Service::inRandomOrder()->first();
        $qty = $service->type === 'kiloan' ? fake()->randomFloat(1, 1, 10) : fake()->numberBetween(1, 5);
        $subtotal = $service->price * $qty;

        return [
            'transaction_id' => Transaction::factory(),
            'service_id' => $service->id,
            'quantity' => $qty,
            'price' => $service->price,
            'subtotal' => $subtotal,
        ];
    }
}
