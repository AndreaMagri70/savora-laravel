<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_recipes_match_the_catalog_and_have_local_photos(): void
    {
        $catalog = require database_path('factories/recipes.php');

        $this->seed();

        foreach ($catalog as $entry) {
            $recipe = Recipe::where('slug', 'demo-'.$entry['key'])->firstOrFail();

            $this->assertSame($entry['title'], $recipe->title);
            $this->assertSame($entry['ingredients'], $recipe->ingredients);
            $this->assertSame($entry['instructions'], $recipe->instructions);
            $this->assertSame($entry['category']['slug'], $recipe->category->slug);
            $this->assertSame($entry['image'], $recipe->image);
            $this->assertFileExists(public_path($recipe->image));
            $this->assertSame('image/jpeg', mime_content_type(public_path($recipe->image)));
        }
    }

    public function test_factory_keeps_recipe_content_category_and_photo_together(): void
    {
        $recipe = RecipeFactory::new()->create();
        $catalog = collect(require database_path('factories/recipes.php'));
        $entry = $catalog->firstWhere('title', $recipe->title);

        $this->assertSame($entry['ingredients'], $recipe->ingredients);
        $this->assertSame($entry['category']['slug'], $recipe->category->slug);
        $this->assertSame($entry['image'], $recipe->image);
    }

    public function test_recipe_photos_appear_in_cards_and_details_with_credit(): void
    {
        $recipe = RecipeFactory::new()->create();

        $this->get(route('recipes.index'))->assertOk()
            ->assertSee(asset($recipe->image));
        $this->get(route('recipes.show', $recipe))->assertOk()
            ->assertSee(asset($recipe->image))
            ->assertSeeText($recipe->image_credit)
            ->assertSee($recipe->image_source);
    }

    public function test_recipes_without_photos_keep_the_category_emoji(): void
    {
        $recipe = RecipeFactory::new()->create([
            'image' => null,
            'image_credit' => null,
            'image_source' => null,
        ]);

        $this->get(route('recipes.index'))->assertOk()
            ->assertSeeText($recipe->category->emoji);
        $this->get(route('recipes.show', $recipe))->assertOk()
            ->assertSeeText($recipe->category->emoji);
    }
}
