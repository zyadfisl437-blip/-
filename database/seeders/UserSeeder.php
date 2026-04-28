<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user (login: admin@soqe.test / password)
        User::query()->updateOrCreate(
            ['email' => 'admin@soqe.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Regular users
        User::factory()->count(10)->create();
    }
}

