<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Order::create(['client' => 'ДИСЕНТ', 'price' => 15000, 'status' => 'В работе']);
        Order::create(['client' => 'Марди Гра', 'price' => 8000, 'status' => 'Готов']);
        Order::create(['client' => 'Завод 24', 'price' => 12000, 'status' => 'Не приступал']);

$this->call(ClientSeeder::class);
    }
}
