<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = new Collection;

        for ($number = 1; $number <= 5; $number++) {
            $users->push(User::firstOrCreate(
                ['email' => "user{$number}@example.com"],
                [
                    'name' => "Utente {$number}",
                    'email_verified_at' => now(),
                    'password' => 'password',
                ],
            ));
        }

        $recipes = require database_path('factories/recipes.php');

        foreach ($recipes as $index => $recipe) {
            $category = Category::firstOrCreate(
                ['slug' => $recipe['category']['slug']],
                $recipe['category'],
            );
            $slug = 'demo-'.$recipe['key'];
            unset($recipe['key'], $recipe['category']);

            Recipe::updateOrCreate(['slug' => $slug], [
                ...$recipe,
                'user_id' => $users[$index % $users->count()]->id,
                'category_id' => $category->id,
            ]);
        }
    }
}
