<?php

namespace App\Http\Controllers;

use App\Models\Recipe; // 1. Importa il Model Recipe
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // 2. Recupera i dati direttamente dal Model
        return view('home', ['recipes' => Recipe::latest()->take(5)->get()]); // 3. Passa i dati alla vista
    }
}
