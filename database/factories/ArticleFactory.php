<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'content' => $this->faker->text(),
            'author' => $this->faker->name(),
            'url' => $this->faker->url(),
            'image_url' => $this->faker->imageUrl(),
            'source' => $this->faker->company(),
            'category' => $this->faker->randomElement(['Technology', 'Sports', 'Business']),
            'published_at' => $this->faker->dateTimeThisYear(),
        ];
    }
}
