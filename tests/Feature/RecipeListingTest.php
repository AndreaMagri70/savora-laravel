<?php

namespace Tests\Feature;

use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeListingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_displays_categories_and_authors_without_n_plus_one_queries(): void
    {
        $this->assertListingDisplaysRelationshipsWithBoundedQueries('home');
    }

    public function test_recipe_index_displays_categories_and_authors_without_n_plus_one_queries(): void
    {
        $this->assertListingDisplaysRelationshipsWithBoundedQueries('recipes.index');
    }

    private function assertListingDisplaysRelationshipsWithBoundedQueries(string $routeName): void
    {
        $recipes = RecipeFactory::new()->count(3)->create()->load(['category', 'user']);
        $this->expectsDatabaseQueryCount(3);

        $response = $this->get(route($routeName));

        $response->assertOk();

        foreach ($recipes as $recipe) {
            $response->assertSeeText($recipe->category->name)
                ->assertSee(asset($recipe->image))
                ->assertSeeText($recipe->user->name);
        }
    }
}
