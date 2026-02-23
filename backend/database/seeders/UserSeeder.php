<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Make sure role_id 1 exists in roles table
        User::firstOrCreate(
            ['email' => 'test@example.com'], // check by email
            [
                'name' => 'Test User',
                'password' => Hash::make('password123'),
                'role_id' => 1, // must exist in roles table
                'email_verified_at' => now()
            ]
        );
    }
}
