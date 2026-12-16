<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\CategoryFactory;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeFilterTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_category_page_displays_only_its_recipes_without_n_plus_one_queries(): void
    {
        $category = CategoryFactory::new()->create();
        $recipes = RecipeFactory::new()->count(3)->for($category)->create();
        $otherRecipe = RecipeFactory::new()->create(['title' => 'Ricetta esclusa dal filtro']);
        $this->expectsDatabaseQueryCount(4);

        $response = $this->get(route('categories.recipes', $category->slug));

        $response->assertOk()->assertSeeText($category->name)
            ->assertDontSeeText($otherRecipe->title);

        foreach ($recipes as $recipe) {
            $response->assertSeeText($recipe->title);
        }
    }

    public function test_author_page_displays_only_their_recipes_without_n_plus_one_queries(): void
    {
        $user = User::factory()->create();
        $recipes = RecipeFactory::new()->count(3)->for($user)->create();
        $otherRecipe = RecipeFactory::new()->create(['title' => 'Ricetta esclusa dal filtro']);
        $this->expectsDatabaseQueryCount(4);

        $response = $this->get(route('users.recipes', $user));

        $response->assertOk()->assertSeeText($user->name)
            ->assertDontSeeText($otherRecipe->title);

        foreach ($recipes as $recipe) {
            $response->assertSeeText($recipe->title);
        }
    }

    public function test_category_and_author_pages_display_an_empty_state_without_recipes(): void
    {
        $category = CategoryFactory::new()->create();
        $user = User::factory()->create();

        $this->get(route('categories.recipes', $category->slug))
            ->assertOk()->assertSeeText('No recipes yet. Check back soon!');
        $this->get(route('users.recipes', $user))
            ->assertOk()->assertSeeText('No recipes yet. Check back soon!');
    }

    public function test_unknown_categories_and_authors_return_404(): void
    {
        $this->get(route('categories.recipes', 'missing-category'))->assertNotFound();
        $this->get(route('users.recipes', 999999))->assertNotFound();
    }

    public function test_cards_and_recipe_details_link_to_category_and_author_pages(): void
    {
        $recipe = RecipeFactory::new()->create()->load(['category', 'user']);
        $categoryUrl = route('categories.recipes', $recipe->category->slug);
        $authorUrl = route('users.recipes', $recipe->user);

        $this->get(route('recipes.index'))->assertOk()
            ->assertSee('href="'.$categoryUrl.'"', false)
            ->assertSee('href="'.$authorUrl.'"', false);
        $this->get(route('recipes.show', $recipe))->assertOk()
            ->assertSee('href="'.$categoryUrl.'"', false)
            ->assertSee('href="'.$authorUrl.'"', false);
    }
}
