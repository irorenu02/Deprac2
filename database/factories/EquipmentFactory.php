<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'equipment_name' => fake()->randomElement([
                'Carbon Fiber Pickleball Paddle',
                'Graphite Control Paddle',
                'Outdoor Pickleball Balls (6-pack)',
                'Indoor Pickleball Balls (3-pack)',
                'Portable Pickleball Net',
                'Pickleball Shoes',
                'Paddle Carry Bag',
                'Overgrip Tape (3-pack)',
                'Court Marker Cones',
                'Performance Socks',
            ]),
            'category' => fake()->randomElement(Equipment::CATEGORIES),
            'unit_price' => fake()->randomFloat(2, 8, 450),
            'description' => fake()->sentence(),
            'availability_status' => fake()->randomElement(Equipment::STATUSES),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes): array => [
            'availability_status' => 'available',
        ]);
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes): array => [
            'availability_status' => 'unavailable',
        ]);
    }
}
