<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['nama' => 'Admin Cafe', 'username' => 'admin', 'password' => Hash::make('123456'), 'role' => 'admin'],
            ['nama' => 'Ahmad Fauzi', 'username' => 'kasir1', 'password' => Hash::make('123456'), 'role' => 'kasir'],
            ['nama' => 'Faruk', 'username' => 'kasir2', 'password' => Hash::make('123456'), 'role' => 'kasir'],
            ['nama' => 'Chef Master', 'username' => 'chef', 'password' => Hash::make('123456'), 'role' => 'chef'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
