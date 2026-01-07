<?php

namespace App\Http\Controllers;
    
use Illuminate\Http\Request;
use App\Models\Page;
class PageController extends Controller
{
        public function show(string $slug)
    {
        
        // Récupérer la page avec ses sections
        $page = Page::query()
            ->with('sections')
            ->where('slug', $slug)
            ->where('is_published',true)
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }
}
