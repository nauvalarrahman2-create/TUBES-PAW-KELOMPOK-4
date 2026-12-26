<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'storage@blackangel.com'],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make('password123'),
                'role' => 'storage_management',
            ]
        );

        User::firstOrCreate(
            ['email' => 'owner@blackangel.com'],
            [
                'name' => 'Owner Black Angel',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        $this->call(DummyDataSeeder::class);
    }
}
