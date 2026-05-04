<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name'     => 'Admin Hôtel',
            'email'    => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Staff user
        User::factory()->create([
            'name'     => 'Staff Hôtel',
            'email'    => 'staff@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);

        $this->call([
            RoomSeeder::class,
            CustomerSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
