<?php

namespace Database\Factories;

use App\Models\Raffle;
use App\Models\TicketPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketPackage>
 */
class TicketPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $minQuantity = $this->faker->numberBetween(TicketPackage::DEFAULT_MIN_QUANTITY, TicketPackage::DEFAULT_MAX_QUANTITY);
        $maxQuantity = $this->faker->numberBetween($minQuantity, TicketPackage::DEFAULT_MAX_QUANTITY);
        $unitPrice = $this->faker->randomFloat(2, 50, 500);

        return [
            'raffle_id' => Raffle::factory(),
            'name' => 'Paquete de '.$minQuantity.'-'.$maxQuantity.' boletos',
            'min_quantity' => $minQuantity,
            'max_quantity' => $maxQuantity,
            'quantity' => intdiv($minQuantity + $maxQuantity, 2),  // Default quantity as average of range
            'price' => number_format($unitPrice * $maxQuantity * 0.9, 2, '.', ''),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => ['is_active' => false]);
    }
}
