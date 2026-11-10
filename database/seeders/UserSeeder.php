<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'firstname' => 'John',
                'lastname' => 'Doe',
                'email' => 'johndoe@gmail.com',
                'email_verified_at' => now(),
                'role' => Role::CUSTOMER,
                'password' => Hash::make('strong@pwd1234'),
            ],
            [
                'firstname' => 'Admin',
                'lastname' => 'Fist',
                'email' => 'adminfist@gmail.com',
                'email_verified_at' => now(),
                'role' => Role::ADMIN,
                'password' => Hash::make('strong@adminpwd1234'),
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
