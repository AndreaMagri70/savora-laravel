<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Database\Factories\CategoryFactory;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipePublicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creation_form_includes_ingredients_and_method_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('recipes.create'))
            ->assertOk()
            ->assertSee('name="ingredients"', false)
            ->assertSee('name="instructions"', false);
    }

    public function test_authenticated_users_can_publish_a_complete_recipe(): void
    {
        $user = User::factory()->create();
        $category = CategoryFactory::new()->create();
        $attributes = RecipeFactory::new()->for($user)->for($category)->raw();
        unset($attributes['image']);

        $response = $this->actingAs($user)->post(route('recipes.store'), $attributes);

        $response->assertSessionHasNoErrors()->assertSessionHas('status', 'Your recipe is live!');
        $this->assertDatabaseCount('recipes', 1);
        $this->assertDatabaseHas('recipes', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => $attributes['title'],
            'ingredients' => $attributes['ingredients'],
            'instructions' => $attributes['instructions'],
        ]);
        $response->assertRedirect(route('recipes.show', Recipe::firstOrFail()));
    }

    public function test_missing_ingredients_and_method_are_reported_on_the_form(): void
    {
        $user = User::factory()->create();
        $category = CategoryFactory::new()->create();
        $attributes = RecipeFactory::new()->for($user)->for($category)->raw();
        unset($attributes['image']);
        unset($attributes['ingredients'], $attributes['instructions']);

        $response = $this->actingAs($user)->from(route('recipes.create'))
            ->post(route('recipes.store'), $attributes);

        $response->assertRedirect(route('recipes.create'))
            ->assertSessionHasErrors([
                'ingredients' => 'The ingredients field is required.',
                'instructions' => 'The method field is required.',
            ]);
        $this->assertDatabaseCount('recipes', 0);

    }

    public function test_creation_form_displays_ingredient_and_method_validation_messages(): void
    {
        $this->withViewErrors([
            'ingredients' => 'The ingredients field is required.',
            'instructions' => 'The method field is required.',
        ]);

        $this->view('recipes.create', [
            'recipe' => new Recipe,
            'categories' => collect(),
        ])->assertSee('The ingredients field is required.')
            ->assertSee('The method field is required.');
    }
}
