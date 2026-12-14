<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;

class RecipeController extends Controller
{
    public function home(): View
    {
        return view('home', ['recipes' => Recipe::latest()->get()]);
    }

    public function index()
    {
        return view('recipes.index', ['recipes' => Recipe::latest()->get()]);
    }

    public function show(Recipe $recipe)
    {
        return view('recipes.show', ['recipe' => $recipe]);
    }
}
