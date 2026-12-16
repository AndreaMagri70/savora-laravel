<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeEditingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authors_can_open_the_prefilled_edit_form(): void
    {
        $user = User::factory()->create();
        $recipe = RecipeFactory::new()->for($user)->create(['title' => 'Risotto ai funghi']);

        $this->actingAs($user)->get(route('recipes.edit', $recipe))
            ->assertOk()->assertViewIs('recipes.edit')
            ->assertSee('value="Risotto ai funghi"', false)
            ->assertSeeText($recipe->ingredients)
            ->assertSeeText('Save changes');
    }

    public function test_other_users_cannot_open_the_edit_form(): void
    {
        $recipe = RecipeFactory::new()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)->get(route('recipes.edit', $recipe))->assertForbidden();
    }

    public function test_guests_are_redirected_to_login_for_edit_and_update(): void
    {
        $recipe = RecipeFactory::new()->create();

        $this->get(route('recipes.edit', $recipe))->assertRedirect(route('login'));
        $this->put(route('recipes.update', $recipe), [])->assertRedirect(route('login'));
    }

    public function test_authors_can_update_recipes_without_changing_owner_slug_or_photo(): void
    {
        $user = User::factory()->create();
        $recipe = RecipeFactory::new()->for($user)->create(['image_path' => 'recipes/existing.jpg']);
        $attributes = $recipe->only(['title', 'category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings']);
        $attributes['title'] = 'Ricetta aggiornata';

        $response = $this->actingAs($user)->put(route('recipes.update', $recipe), $attributes);

        $response->assertSessionHasNoErrors()->assertRedirect(route('recipes.show', $recipe));
        $this->assertDatabaseCount('recipes', 1);
        $this->assertDatabaseHas('recipes', [
            'id' => $recipe->id,
            'title' => 'Ricetta aggiornata',
            'user_id' => $user->id,
            'slug' => $recipe->slug,
            'image_path' => 'recipes/existing.jpg',
        ]);
    }

    public function test_other_users_cannot_update_recipes(): void
    {
        $recipe = RecipeFactory::new()->create();
        $otherUser = User::factory()->create();
        $attributes = $recipe->only(['title', 'category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings']);
        $attributes['title'] = 'Modifica non autorizzata';

        $this->actingAs($otherUser)->put(route('recipes.update', $recipe), $attributes)->assertForbidden();

        $this->assertDatabaseHas('recipes', ['id' => $recipe->id, 'title' => $recipe->title]);
    }

    public function test_invalid_changes_leave_the_recipe_unchanged(): void
    {
        $user = User::factory()->create();
        $recipe = RecipeFactory::new()->for($user)->create();
        $attributes = $recipe->only(['title', 'category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings']);
        $attributes['title'] = '';

        $this->actingAs($user)->put(route('recipes.update', $recipe), $attributes)->assertSessionHasErrors('title');

        $this->assertDatabaseHas('recipes', ['id' => $recipe->id, 'title' => $recipe->title]);
    }

    public function test_authors_can_upload_a_new_photo_while_editing(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $recipe = RecipeFactory::new()->for($user)->create();
        $attributes = $recipe->only(['title', 'category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings']);
        $attributes['image'] = UploadedFile::fake()->createWithContent(
            'cover.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='),
        );

        $this->actingAs($user)->put(route('recipes.update', $recipe), $attributes)
            ->assertSessionHasNoErrors()->assertRedirect(route('recipes.show', $recipe));

        Storage::disk('public')->assertExists($recipe->fresh()->image_path);
    }
}
