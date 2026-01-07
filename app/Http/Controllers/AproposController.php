<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class AproposController extends Controller
{
 public function apropos()
{
    $page = Page::where('slug', 'a-propos')
        ->with(['sections' => fn ($q) => $q->whereRaw('LOWER(title) = ?', ['a propos'])])
        ->firstOrFail();

    return view('components.apropos', compact('page'));
}


}
