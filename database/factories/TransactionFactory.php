<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = $this->faker->numberBetween(10000, 500000);

        return [
            'user_id'          => User::factory(),
            'invoice_number'   => 'TRX-' . now()->format('Ymd') . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'total_items'      => $this->faker->numberBetween(1, 10),
            'subtotal'         => $total,
            'total_price'      => $total,
            'cash_received'    => $total,
            'cash_change'      => 0,
            'payment_method'   => $this->faker->randomElement(['Tunai', 'Debit Card', 'QRIS']),
            'status'           => 'Lunas',
            'transaction_date' => now(),
        ];
    }
}
