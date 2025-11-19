<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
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
            'title' => $this->faker->sentence(3),
            'category_id' => Category::factory(),
            'selling_price' => $this->faker->randomFloat(2, 1000, 3000),
            'cost_price' => $this->faker->randomFloat(2, 500, 1000),
            'description' => $this->faker->randomElement(['online only', 'physical only', 'online/physical']),
            // 'image' => 'courses/' . $this->faker->image('public/courses', 640, 480, null, false),
        ];

    }
}
