<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Operator
        \App\Models\User::factory()->create([
            'name' => 'Operator User',
            'email' => 'operator@example.com',
            'password' => bcrypt('password'),
            'role' => 'operator',
        ]);

        // Messengers
        \App\Models\User::factory()->create([
            'name' => 'Juan Messenger',
            'email' => 'messenger1@example.com',
            'password' => bcrypt('password'),
            'role' => 'messenger',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Pedro Messenger',
            'email' => 'messenger2@example.com',
            'password' => bcrypt('password'),
            'role' => 'messenger',
        ]);

        // Carnets
        \App\Models\Carnet::factory(50)->create([
            'created_by' => 1,
        ]);
    }
}
