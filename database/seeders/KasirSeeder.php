<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update test kasir user (idempotent)
        User::updateOrCreate([
            'email' => 'kasir@algocoffee.com',
        ], [
            'name' => 'Kasir Test',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'status' => 'active',
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        // Create or update test admin user
        User::updateOrCreate([
            'email' => 'admin@algocoffee.com',
        ], [
            'name' => 'Admin Algo',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '081234567891',
            'email_verified_at' => now(),
        ]);

        // Create or update another kasir
        User::updateOrCreate([
            'email' => 'kasir2@algocoffee.com',
        ], [
            'name' => 'Kasir Kedua',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'status' => 'active',
            'phone' => '081234567892',
            'email_verified_at' => now(),
        ]);
    }
}
