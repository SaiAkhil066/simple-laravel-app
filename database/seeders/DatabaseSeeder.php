<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Learn Laravel',
            'description' => 'Understand routing, controllers, and views',
            'completed' => false,
        ]);

        Task::create([
            'title' => 'Build a project',
            'description' => 'Create a real Laravel application',
            'completed' => false,
        ]);

        Task::create([
            'title' => 'Deploy to server',
            'description' => 'Push the app live',
            'completed' => false,
        ]);
    }
}
