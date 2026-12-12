<?php

namespace Database\Seeders;

use App\Models\AccountInfo;
use App\Models\User;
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
            'names' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '04243490497'
        ]);
        AccountInfo::factory()->create([
            'user_id' => User::where('email', 'test@example.com')->first()->id,
        ]);
    }
}
