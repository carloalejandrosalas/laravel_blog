<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VisitorPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Automatic default user creation if no users exist in the database
        if (DB::table('users')->count() === 0) {
            User::factory()->create([
                'name' => env('DEFAULT_USER_NAME'),
                'email' => env('DEFAULT_USER_EMAIL'),
                'password' => Hash::make(env('DEFAULT_USER_PASSWORD')),
            ]);
        }

        // Enroll additional users
        User::factory(10)->create();

        // Execute the post seeder to populate posts in the database
        $this->call(PostSeeder::class);

        VisitorPost::factory(20)->create();
    }
}
