<?php

namespace Database\Seeders;

use App\Models\Likeable;
use Illuminate\Database\Seeder;

class LikeableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Likeable::factory(20)->create();
    }
}
