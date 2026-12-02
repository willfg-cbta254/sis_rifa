<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Raffle>
 */
class RaffleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Sorteo '.$this->faker->unique()->word(),
            'draw_date' => $this->faker->dateTimeBetween('+1 day', '+6 months')->format('Y-m-d'),
            'prize' => $this->faker->randomElement(['Bono de $10,000', 'Automóvil nuevo', 'Viaje internacional', 'Electrodomésticos']),
            'prize_images' => [],
            'ticket_price' => $this->faker->randomFloat(2, 50, 500),
            'ticket_count' => $this->faker->numberBetween(10, 100),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => ['is_active' => false]);
    }
}
