<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dessert.com'],
            [
                'name' => 'Admin Dessert',
                'password' => Hash::make('admin12345'),
            ]
        );

        $this->call([
            DessertSeeder::class,
        ]);
    }
}
