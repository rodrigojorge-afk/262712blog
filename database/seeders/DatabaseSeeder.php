<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            ['email' => 'rodrigo@example.com'],
            [
                'name' => 'Rodrigo',
                'password' => bcrypt('password'),
            ]
        );

        if (\App\Models\Post::count() == 0) {
            \App\Models\Post::factory(15)->create();
        }
    }
}
