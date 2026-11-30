<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Tourism;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tourism>
 */
class TourismFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(3, true),
            'slug' => fake()->unique()->slug(3),
            'district' => fake()->randomElement(['Gunungpati', 'Banyumanik', 'Tembalang', 'Mijen', 'Bandungan']),
            'address' => fake()->address(),
            'description' => fake()->paragraph(),
            'opening_hours' => '08.00-17.00',
            'ticket_price' => fake()->numberBetween(0, 100000),
            'image_url' => fake()->imageUrl(),
            'gallery' => [],
            'map_url' => null,
            'is_popular' => fake()->boolean(),
            'is_published' => true,
        ];
    }
}
