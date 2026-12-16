<?php

namespace App\Http\Controllers;

use App\Models\Category; // 1. Importa il Model Recipe
use App\Models\Recipe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // 2. Recupera i dati direttamente dal Model
        return view('home', [
            'recipes' => Recipe::with(['category', 'user'])->latest()->take(5)->get(),
            'categories' => Category::latest()
                ->orderByDesc('id')
                ->take(5)
                ->get()
                ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
        ]);
    }
}
