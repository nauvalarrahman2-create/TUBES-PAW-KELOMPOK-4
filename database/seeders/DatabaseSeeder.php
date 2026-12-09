<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun 1: Storage Management (Full Akses)
        User::create([
            'name' => 'Admin Gudang',
            'email' => 'storage@blackangel.com',
            'password' => Hash::make('password123'),
            'role' => 'warehouse_staff',
        ]);

        // Akun 2: Owner (Read-Only Dashboard & Laporan)
        
        User::create([
            'name' => 'Owner Black Angel',
            'email' => 'owner@blackangel.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Owner Black Angel',
            'email' => 'owner2@blackangel.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);
        
    }
}