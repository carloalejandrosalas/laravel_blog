<?php

namespace Database\Factories;

use App\Models\Likeable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Likeable>
 */
class LikeableFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'likeable_id' => Likeable::factory(),
            'likeable_type' => Likeable::class,
        ];
    }
}
