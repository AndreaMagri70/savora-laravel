<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Database\Factories\CategoryFactory;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeImageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_uploaded_recipe_photos_are_stored_publicly_and_displayed(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'local']);
        $user = User::factory()->create();
        $category = CategoryFactory::new()->create();
        $attributes = RecipeFactory::new()->for($user)->for($category)->raw();
        $attributes['image'] = UploadedFile::fake()->createWithContent(
            'cover.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='),
        );

        $response = $this->actingAs($user)->post(route('recipes.store'), $attributes);

        $response->assertSessionHasNoErrors();
        $recipe = Recipe::firstOrFail();
        Storage::disk('public')->assertExists($recipe->image_path);
        $this->assertSame(Storage::disk('public')->url($recipe->image_path), $recipe->image_url);
        $response->assertRedirect(route('recipes.show', $recipe));
        $this->get(route('recipes.index'))->assertOk()->assertSee('src="'.$recipe->image_url.'"', false);
        $this->get(route('recipes.show', $recipe))->assertOk()->assertSee('src="'.$recipe->image_url.'"', false);
    }

    public function test_uploaded_photos_take_precedence_over_catalog_photos(): void
    {
        Storage::fake('public');
        $recipe = RecipeFactory::new()->create(['image_path' => 'recipes/uploaded-cover.png']);
        $expectedUrl = Storage::disk('public')->url('recipes/uploaded-cover.png');

        $this->get(route('recipes.show', $recipe))->assertOk()
            ->assertSee('src="'.$expectedUrl.'"', false)
            ->assertDontSee('src="'.asset($recipe->image).'"', false)
            ->assertDontSeeText($recipe->image_credit);
    }

    public function test_invalid_uploads_are_rejected_without_creating_a_recipe(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $category = CategoryFactory::new()->create();
        $attributes = RecipeFactory::new()->for($user)->for($category)->raw();
        $attributes['image'] = UploadedFile::fake()->createWithContent('cover.txt', 'Not an image');

        $this->actingAs($user)->post(route('recipes.store'), $attributes)
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('recipes', 0);
        Storage::disk('public')->assertDirectoryEmpty('recipes');
    }
}
