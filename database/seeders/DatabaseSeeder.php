<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ServiceSeeder::class,
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@sheba.xyz',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Test User',
            'email' => 'test@sheba.xyz',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}
