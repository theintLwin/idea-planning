<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\IdeaSeeder;
use Database\Seeders\StepSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Theint Lwin',
            'email' => 'theint@gmail.com',
            'password' => 'auau1234'
        ]);
        $this->call(IdeaSeeder::class);
       $this->call(StepSeeder::class);
    }
}
