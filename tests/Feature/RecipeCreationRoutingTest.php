<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeCreationRoutingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_users_can_open_the_recipe_creation_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('recipes.create'))
            ->assertOk()
            ->assertViewIs('recipes.create')
            ->assertSeeText('Publish recipe');
    }

    public function test_guests_are_redirected_to_login_when_opening_the_creation_form(): void
    {
        $this->get(route('recipes.create'))->assertRedirect(route('login'));
    }

    public function test_guests_cannot_submit_recipes(): void
    {
        $this->post(route('recipes.store'), [])->assertRedirect(route('login'));
    }

    public function test_guests_can_still_browse_recipes_and_view_a_recipe(): void
    {
        $recipe = RecipeFactory::new()->create();

        $this->get(route('recipes.index'))->assertOk()->assertSeeText($recipe->title);
        $this->get(route('recipes.show', $recipe))->assertOk()->assertSeeText($recipe->title);
    }
}
