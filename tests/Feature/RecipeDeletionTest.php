<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeDeletionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authors_can_delete_their_recipe_and_uploaded_photo(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'local']);
        $user = User::factory()->create();
        $recipe = RecipeFactory::new()->for($user)->create(['image_path' => 'recipes/uploaded.jpg']);
        Storage::disk('public')->put($recipe->image_path, 'photo');

        $this->actingAs($user)->get(route('recipes.show', $recipe))->assertOk()
            ->assertSee('action="'.route('recipes.destroy', $recipe).'"', false);
        $this->delete(route('recipes.destroy', $recipe))->assertRedirect(route('recipes.index'))
            ->assertSessionHas('status', 'Recipe deleted.');

        $this->assertModelMissing($recipe);
        Storage::disk('public')->assertMissing($recipe->image_path);
        $this->assertFileExists(public_path($recipe->image));
        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertDatabaseHas('categories', ['id' => $recipe->category_id]);
    }

    public function test_other_users_cannot_delete_a_recipe_or_its_photo(): void
    {
        Storage::fake('public');
        $recipe = RecipeFactory::new()->create(['image_path' => 'recipes/uploaded.jpg']);
        $otherUser = User::factory()->create();
        Storage::disk('public')->put($recipe->image_path, 'photo');

        $this->actingAs($otherUser)->delete(route('recipes.destroy', $recipe))->assertForbidden();

        $this->assertModelExists($recipe);
        Storage::disk('public')->assertExists($recipe->image_path);
    }

    public function test_guests_cannot_delete_recipes(): void
    {
        $recipe = RecipeFactory::new()->create();

        $this->delete(route('recipes.destroy', $recipe))->assertRedirect(route('login'));

        $this->assertModelExists($recipe);
    }

    public function test_deleting_a_missing_recipe_returns_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->delete(route('recipes.destroy', 'missing-recipe'))->assertNotFound();
    }
}
