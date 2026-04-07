<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make("supersecret"),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Collaborateur User',
            'email' => 'collab@example.com',
            'role' => 'collaborateur',
            'password' => Hash::make("supersecret"),
        ]);

        User::factory(5)->create();
    }
}
