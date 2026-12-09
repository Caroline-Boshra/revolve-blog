<?php

namespace Database\Factories;

use App\Models\Post;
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
            // "title"=>$this->faker->text(100),
            'title'   => fake()->sentence(6),
            "content"=>$this->faker->paragraph(5),
            "image"=> 'assets/images/news/f' . fake()->numberBetween(1, 12) . '.jpg',

        ];
    }
}
