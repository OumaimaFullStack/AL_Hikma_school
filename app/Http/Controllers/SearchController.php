<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));
        if ($q === '') return redirect()->back();

        $slug = Str::slug($q);

        //  Pages NON-CMS (statiques) : accueil / contact
        $staticRoutes = [
            'accueil'  => route('acceuil'),
            'home'     => route('acceuil'),
            'contact'  => route('contact'),
            'contacts' => route('contact'),
        ];

        if (isset($staticRoutes[$slug])) {
            return redirect($staticRoutes[$slug]);
        }

        // CMS : match exact sur slug
        if ($page = Page::where('slug', $slug)->first()) {
            return redirect()->route('pages.show', $page->slug);
        }

        //  CMS : match exact titre
        if ($page = Page::whereRaw('LOWER(title) = ?', [mb_strtolower($q)])->first()) {
            return redirect()->route('pages.show', $page->slug);
        }

        //  CMS : match partiel (ex: "primaire" -> "academique-primaire")
        $candidates = Page::query()
            ->where('slug', 'like', "%{$slug}%")
            ->orWhere('title', 'like', "%{$q}%")
            ->limit(2)
            ->get();

        if ($candidates->count() === 1) {
            return redirect()->route('pages.show', $candidates->first()->slug);
        }

        // Sinon : page de résultats
        $pages = Page::query()
            ->where('title', 'like', "%{$q}%")
            ->orWhere('content', 'like', "%{$q}%")
            ->get();

        return view('search.results', compact('q', 'pages'));
    }
}
