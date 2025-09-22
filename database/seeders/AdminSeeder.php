<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@example.com', // unique key to avoid duplicates
            ],
            [
                'fname'     => 'System',
                'lname'     => 'Administrator',
                'username'  => 'admin',
                'password'  => Hash::make('password'), // change to a strong password
                'user_type' => 'admin',
                'status'    => 'approved',
            ]
        );
    }
}
