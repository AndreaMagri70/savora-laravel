<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $recipe = fake()->randomElement(require database_path('factories/recipes.php'));
        $category = $recipe['category'];
        unset($recipe['key'], $recipe['category']);

        return [
            'user_id' => User::factory(),
            'category_id' => fn (): int => Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category,
            )->id,
            ...$recipe,
        ];
    }
}
