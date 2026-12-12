<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo librarian for login. Project 1 used username "librarian"; Sanctum
 * logs in by email, so the username became librarian@library.test.
 * The User model hashes the password automatically.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Librarian', 'email' => 'librarian@library.test', 'password' => 'password123'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user);
        }

        echo "Demo users ready: " . count($users) . "\n";
    }
}
