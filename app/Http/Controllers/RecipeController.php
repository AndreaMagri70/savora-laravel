<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class RecipeController extends Controller
{
    public function home(): View
    {
        return view('home', ['recipes' => self::recipes()]);
    }

    public function index(): View
    {
        return view('recipes.index', ['recipes' => self::recipes()]);
    }

    public function show(string $slug): View
    {
        $recipe = collect(self::recipes())->firstWhere('slug', $slug);

        if (! $recipe) {
            abort(404);
        }

        return view('recipes.show', ['recipe' => $recipe]);
    }

    public static function recipes(): array
    {
        return $recipes = [
            [
                'slug' => 'pasta-al-pomodoro',
                'title' => 'Pasta al pomodoro',
                'description' => 'Un primo piatto semplice e gustoso.',
                'emoji' => '🍝',
                'minutes' => 20,
                'servings' => 4,
            ],
            [
                'slug' => 'risotto-ai-funghi',
                'title' => 'Risotto ai funghi',
                'description' => 'Un risotto cremoso e profumato ai funghi.',
                'emoji' => '🍄',
                'minutes' => 30,
                'servings' => 4,
            ],
            [
                'slug' => 'tiramisu-classico',
                'title' => 'Tiramisù classico',
                'description' => 'Il dolce italiano con caffè, mascarpone e cacao.',
                'emoji' => '🍰',
                'minutes' => 45,
                'servings' => 6,
            ],
        ];
    }
}
