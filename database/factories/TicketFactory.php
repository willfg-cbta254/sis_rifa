<?php

namespace Database\Factories;

use App\Models\Purchase;
use App\Models\Raffle;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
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
            'purchase_id' => null,
            'number' => $this->faker->unique()->numerify('#####'),
            'sold_at' => null,
        ];
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes): array => [
            'purchase_id' => Purchase::factory(),
            'sold_at' => now(),
        ]);
    }
}
