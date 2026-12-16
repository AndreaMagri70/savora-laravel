<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeding_reuses_the_same_five_authors_across_runs(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseCount('recipes', 8);
        $this->assertDatabaseCount('categories', 5);

        $authorIds = User::pluck('id');

        $this->seed();

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseCount('recipes', 8);
        $this->assertDatabaseCount('categories', 5);
        $this->assertSame(0, Recipe::whereNotIn('user_id', $authorIds)->count());

        for ($number = 1; $number <= 5; $number++) {
            $this->assertDatabaseHas('users', [
                'email' => "user{$number}@example.com",
                'name' => "Utente {$number}",
            ]);
        }
    }
}
