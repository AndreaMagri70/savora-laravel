<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $recipe = fake()->randomElement(require database_path('factories/recipes.php'));
        $category = $recipe['category'];

        return [
            ...$category,
            'slug' => $category['slug'].'-'.Str::lower(Str::random(8)),
        ];
    }
}
