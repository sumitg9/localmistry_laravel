<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@localmistry.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@localmistry.com',
                'password' => Hash::make('Admin@1234'),
                'is_admin' => true,
            ]
        );
    }
}
