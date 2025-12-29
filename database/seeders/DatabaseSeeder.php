<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Chef',
            'email' => 'admin@foodhub.com',
            'password' => bcrypt('password'),
        ]);

        // Create Sample Restaurant
        $restaurant = \App\Models\Restaurant::create([
            'name' => 'The Golden Fork',
            'address' => '123 Culinary Ave, Food City',
            'phone' => '+1 234 567 890',
            'email' => 'contact@goldenfork.com',
            'description' => 'A fine dining experience with modern culinary twists.',
            'rating' => 4.8,
        ]);

        // Create Sample Foods
        $foods = [
            ['name' => 'Truffle Mushroom Risotto', 'price' => 24.00, 'category' => 'main-course', 'image' => null, 'description' => 'Creamy arborio rice with black truffles.'],
            ['name' => 'Wagyu Beef Burger', 'price' => 18.50, 'category' => 'main-course', 'image' => null, 'description' => 'Premium wagyu beef patty with brioche bun.'],
            ['name' => 'Caesar Salad', 'price' => 12.00, 'category' => 'salad', 'image' => null, 'description' => 'Crisp romaine lettuce with parmesan and croutons.'],
            ['name' => 'Chocolate Lava Cake', 'price' => 10.00, 'category' => 'dessert', 'image' => null, 'description' => 'Warm chocolate cake with a molten center.'],
        ];

        foreach ($foods as $food) {
            \App\Models\Food::create(array_merge($food, ['restaurant_id' => $restaurant->id, 'is_available' => true]));
        }

        // Create Sample Tables
        $floors = ['Ground Floor' => 10, 'Second Floor' => 8];
        foreach ($floors as $floor => $count) {
            for ($i = 1; $i <= $count; $i++) {
                \App\Models\Table::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => ($floor == 'Ground Floor' ? 'G' : 'S') . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'floor' => $floor,
                    'status' => 'available',
                    'guests' => rand(2, 6)
                ]);
            }
        }

        // Mark a few tables as occupied
        $tables = \App\Models\Table::all();
        if ($tables->count() > 0) {
            $tables[1]->update(['status' => 'occupied', 'guest_name' => 'John Doe', 'guests' => 4]);
            $tables[5]->update(['status' => 'occupied', 'guest_name' => 'Alice Smith', 'guests' => 2]);
        }
    }
}
