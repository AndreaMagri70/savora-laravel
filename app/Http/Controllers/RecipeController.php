<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;

#[Middleware('auth', except: ['index', 'show'])]
class RecipeController extends Controller
{
    public function home(): View
    {
        return view('home', ['recipes' => Recipe::with(['category', 'user'])->latest()->get()]);
    }

    public function index()
    {
        return view('recipes.index', ['recipes' => Recipe::with(['category', 'user'])->latest()->get()]);
    }

    public function category(Category $category): View
    {
        return view('recipes.index', [
            'title' => $category->name,
            'recipes' => $category->recipes()->with(['category', 'user'])->latest()->get(),
        ]);
    }

    public function user(User $user): View
    {
        return view('recipes.index', [
            'title' => "Recipes by {$user->name}",
            'recipes' => $user->recipes()->with(['category', 'user'])->latest()->get(),
        ]);
    }

    public function show(Recipe $recipe): View
    {
        return view('recipes.show', ['recipe' => $recipe->load(['category', 'user'])]);
    }

    public function create()
    {
        return view('recipes.create', [
            'recipe' => new Recipe,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(RecipeRequest $request)
    {
        $attributes = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $attributes['image_path'] = $request->file('image')->store('recipes', 'public');
        }

        $recipe = $request->user()->recipes()->create($attributes);

        return redirect()->route('recipes.show', $recipe)->with('status', 'Your recipe is live!');
    }

    #[Authorize('update', 'recipe')]
    public function edit(Recipe $recipe): View
    {
        return view('recipes.edit', [
            'recipe' => $recipe,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    #[Authorize('update', 'recipe')]
    public function update(RecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        $attributes = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $attributes['image_path'] = $request->file('image')->store('recipes', 'public');
        }

        $recipe->update($attributes);

        return redirect()->route('recipes.show', $recipe)->with('status', 'Your recipe has been updated!');
    }

    #[Authorize('delete', 'recipe')]
    public function destroy(Recipe $recipe): RedirectResponse
    {
        if ($recipe->image_path) {
            Storage::disk('public')->delete($recipe->image_path);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')->with('status', 'Recipe deleted.');
    }
}
