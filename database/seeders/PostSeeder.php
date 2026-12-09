<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create();

        $categories = collect(['Travel', 'Lifestyle', 'Food', 'Explore', 'Music'])
            ->map(fn ($name) => Category::create(['name' => $name]));

        Post::factory(20)
            ->for($user, 'user')
            ->create()
            ->each(fn ($post) => $post->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')
            ));
    }
}
