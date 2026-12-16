<?php

namespace Tests\Feature;

use App\Mail\RecipeOfTheWeek;
use App\Models\User;
use Database\Factories\RecipeFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendRecipeOfTheWeekTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_latest_published_recipe_is_queued_for_every_user_without_favourites(): void
    {
        $this->freezeTime();
        $users = User::factory()->count(2)->create();
        $latestRecipe = RecipeFactory::new()->for($users[0])->create(['created_at' => now()]);
        RecipeFactory::new()->for($users[0])->create(['created_at' => now()->subDay()]);
        Mail::fake();

        $this->artisan('savora:recipe-of-the-week')->assertSuccessful();

        Mail::assertQueued(RecipeOfTheWeek::class, 2);

        foreach ($users as $user) {
            Mail::assertQueued(RecipeOfTheWeek::class, fn (RecipeOfTheWeek $mail): bool => $mail->recipe->is($latestRecipe) && $mail->hasTo($user->email)
            );
        }
    }

    public function test_latest_id_breaks_ties_when_recipes_have_the_same_creation_time(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        RecipeFactory::new()->for($user)->create(['created_at' => now()]);
        $latestRecipe = RecipeFactory::new()->for($user)->create(['created_at' => now()]);
        Mail::fake();

        $this->artisan('savora:recipe-of-the-week')->assertSuccessful();

        Mail::assertQueued(RecipeOfTheWeek::class, fn (RecipeOfTheWeek $mail): bool => $mail->recipe->is($latestRecipe));
    }

    public function test_no_email_is_queued_when_there_are_no_recipes(): void
    {
        User::factory()->create();
        Mail::fake();

        $this->artisan('savora:recipe-of-the-week')
            ->expectsOutput('There are no recipes to send.')
            ->assertSuccessful();

        Mail::assertNothingOutgoing();
    }

    public function test_email_describes_the_latest_recipe_without_claiming_it_is_the_most_saved(): void
    {
        $recipe = RecipeFactory::new()->create();
        $mail = new RecipeOfTheWeek($recipe);

        $mail->assertSeeInHtml('Discover our latest recipe:')
            ->assertSeeInHtml($recipe->title)
            ->assertDontSeeInHtml('than any other recipe');
    }
}
