<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;


class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::create(['name' => 'Дмитрий', 'phone' => '+(996)555-38-18-81', 'email' => 'qwe@qwe.qwe', 'note' => 'Просто Дима']);
        Client::create(['name' => 'Gena', 'phone' => '+(7)1112-3334-251', 'email' => 'asd@asd.asd', 'note' => '']);
        Client::create(['name' => 'Tetra', 'phone' => '+(5551)12312331232', 'email' => 'asdzxc@qwe.qwe', 'note' => '12']);
    }
}
