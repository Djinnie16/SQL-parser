<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed users
        $users = [];
        for ($i = 1; $i <= 50; $i++) {
            $users[] = [
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'city' => ['New York', 'London', 'Tokyo', 'Paris', 'Berlin'][rand(0, 4)],
                'age' => rand(20, 60),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('users')->insert($users);

        // Seed products
        $products = [];
        $productNames = ['Laptop', 'Mouse', 'Keyboard', 'Monitor', 'Phone', 'Tablet', 'Headphones', 'Charger', 'Case', 'Stand'];
        for ($i = 1; $i <= 20; $i++) {
            $products[] = [
                'name' => $productNames[rand(0, 9)] . ' ' . $i,
                'description' => 'Description for product ' . $i,
                'price' => rand(100, 2000) + (rand(0, 99) / 100),
                'stock' => rand(0, 100),
                'active' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('products')->insert($products);

        // Seed orders
        $orders = [];
        $usedCombinations = []; // Track used user_id + order_date combinations

        for ($i = 1; $i <= 200; $i++) {
            do {
                $userId = rand(1, 50);
                $orderDate = now()->subDays(rand(0, 365))->format('Y-m-d');
                $combination = $userId . '-' . $orderDate;
            } while (isset($usedCombinations[$combination])); // Ensure unique
            
            $usedCombinations[$combination] = true;
            
            $orders[] = [
                'user_id' => $userId,
                'amount' => rand(10, 1000) + (rand(0, 99) / 100),
                'status' => ['pending', 'completed', 'cancelled', 'shipped'][rand(0, 3)],
                'order_date' => $orderDate,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('orders')->insert($orders);
    }
}