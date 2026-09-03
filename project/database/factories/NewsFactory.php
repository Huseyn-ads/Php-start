<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title"=> $this->faker->sentence,
            "slug" => $this->faker->slug,
            "image" => 'https://picsum.photos',
            "category" => $this->faker->randomElement(["sport", "main", "ekology", "envoriment", "it", "people"]),
            "description" => $this->faker->paragraph,
            "published_at" => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
