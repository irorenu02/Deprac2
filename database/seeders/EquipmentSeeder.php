<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EquipmentSeeder extends Seeder
{
    /**
     * Seed the application's database with sample pickleball equipment.
     */
    public function run(): void
    {
        if (Equipment::query()->exists()) {
            return;
        }

        $user = User::where('email', 'test@example.com')->first()
            ?? User::factory()->create([
                'name' => 'Test User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
            ]);

        $items = [
            ['Carbon Fiber Pickleball Paddle', 'Paddles', 89.95, 'Lightweight carbon fiber face with a cushioned grip.', 'available'],
            ['Graphite Control Paddle', 'Paddles', 64.50, 'Control-oriented paddle for precise dinks and drops.', 'available'],
            ['Outdoor Pickleball Balls (6-pack)', 'Balls', 14.99, 'All-weather outdoor balls with a durable seam.', 'available'],
            ['Indoor Pickleball Balls (3-pack)', 'Balls', 9.99, 'Quiet indoor balls for gym and community-center play.', 'available'],
            ['Portable Pickleball Net', 'Nets', 149.00, 'Regulation-size net with a collapsible steel frame.', 'available'],
            ['Pickleball Court Shoes', 'Shoes', 79.00, 'Non-marking soles designed for lateral court movement.', 'unavailable'],
            ['Paddle Carry Bag', 'Bags', 34.95, 'Padded bag with room for two paddles and accessories.', 'available'],
            ['Overgrip Tape (3-pack)', 'Accessories', 12.50, 'Moisture-absorbing replacement grips.', 'available'],
            ['Court Marker Cones', 'Accessories', 18.00, 'Set of six cones for drills and court setup.', 'available'],
            ['Performance Athletic Socks', 'Apparel', 16.99, 'Cushioned crew socks for long matches.', 'unavailable'],
            ['Pickleball Rule Book', 'Other', 8.50, 'Quick reference guide for scoring and rules.', 'available'],
            ['Water Bottle 750ml', 'Other', 15.00, 'Insulated bottle to stay hydrated on court.', 'available'],
        ];

        foreach ($items as [$name, $category, $price, $description, $status]) {
            Equipment::create([
                'user_id' => $user->id,
                'equipment_name' => $name,
                'category' => $category,
                'unit_price' => $price,
                'description' => $description,
                'availability_status' => $status,
            ]);
        }
    }
}
