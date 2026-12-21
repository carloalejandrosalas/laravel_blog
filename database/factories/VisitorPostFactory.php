<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use App\Models\VisitorPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitorPost>
 */
class VisitorPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        // Determine if the visitor is anonymous or a registered user
        $userId = null;
        $visitorKey = null;
        $isAnonymous = $this->faker->boolean();

        // In case of an anonymous visitor, generate a visitor key
        if ($isAnonymous) {
            $visitorKey = $this->faker->uuid();
        } else {
            // Otherwise, assign a registered user ID.
            $userId = User::factory();
        }

        return [
            //
            'visitor_key' => $visitorKey,
            'user_id' => $userId,
            'post_id' => Post::factory(),
        ];
    }
}
