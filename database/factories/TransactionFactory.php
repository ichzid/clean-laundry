<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;
use App\Models\User;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-2 months', 'now');
        $estimatedDays = fake()->numberBetween(1, 3);
        $completionDate = (clone $date)->modify("+{$estimatedDays} days");

        return [
            'invoice_number' => 'INV-' . $date->format('ymd') . '-' . fake()->unique()->numerify('####'),
            'customer_id' => Customer::factory(),
            'user_id' => User::inRandomOrder()->first()->id ?? 1, // Akan ambil Kasir/Admin secara random
            'transaction_date' => $date->format('Y-m-d'),
            'estimated_completion_date' => $completionDate->format('Y-m-d'),
            'status' => fake()->randomElement(['baru', 'proses', 'selesai', 'diambil']),
            'payment_status' => fake()->randomElement(['belum_lunas', 'lunas']),
            'total_amount' => 0, // Akan di-update setelah details dibuat
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }
}
