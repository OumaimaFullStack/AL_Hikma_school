<?php

namespace App\Http\Controllers;

use App\Models\Accueil;
use App\Models\Page;

class AccueilController extends Controller
{
    public function index()
    {
        $accueil = Accueil::query()->first();

        $about = Page::query()
            ->with('sections')
            ->where('slug', 'a-propos')
            ->first();

        return view('components.accueil', compact('accueil', 'about'));
    }
}
