<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use App\PostStatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'image_url' => $this->faker->imageUrl(),
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraph(),
            'slug' => $this->faker->slug(),
            'tags' => $this->faker->words(3),
            'status' => $this->faker->randomElement([
                PostStatusEnum::DRAFT,
                PostStatusEnum::PUBLISHED,
                PostStatusEnum::ARCHIVED]
            ),
            'sample_description' => $this->faker->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
