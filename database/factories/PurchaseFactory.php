<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Raffle;
use App\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'raffle_id' => Raffle::factory(),
            'customer_id' => Customer::factory(),
            'payment_method' => $this->faker->randomElement(PaymentMethod::cases()),
            'payment_receipt_path' => null,
            'amount' => fn (array $attributes): string => (string) (Raffle::find($attributes['raffle_id'])?->ticket_price ?? $this->faker->randomFloat(2, 50, 500)),
            'paid_at' => now(),
        ];
    }

    public function withPaymentMethod(PaymentMethod $paymentMethod): static
    {
        return $this->state(fn (array $attributes): array => ['payment_method' => $paymentMethod]);
    }
}
