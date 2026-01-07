@extends('layout.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-2xl font-bold mb-6">
        Résultats pour : <span class="text-green-700">"{{ $q }}"</span>
    </h1>

    {{-- Pages --}}
    @if($pages->count())
        <h2 class="text-xl font-semibold mb-6">Pages</h2>

        <div class="space-y-10 mb-12">
            @foreach($pages as $page)
                <article class="bg-white rounded-lg shadow p-6">

                    <h3 class="text-xl font-bold mb-4 text-[rgb(var(--primary))]">
                        {{ $page->title }}
                    </h3>

                    {{-- Contenu (extrait ou complet) --}}
                    <div class="prose max-w-none text-gray-700">
                        {!! Str::limit(strip_tags($page->content), 500) !!}
                    </div>

                    {{-- Optionnel : bouton "Voir la page" --}}
                    {{-- 
                    <a href="{{ route('pages.show', $page->slug) }}"
                       class="inline-block mt-4 text-green-700 font-medium hover:underline">
                        Lire la page complète →
                    </a>
                    --}}
                </article>
            @endforeach
        </div>
    @endif

    {{-- Actualités --}}
    @if($actualites->count())
        <h2 class="text-xl font-semibold mb-4">Actualités</h2>
        <ul class="space-y-2 mb-8">
            @foreach($actualites as $a)
                <li class="bg-white p-4 rounded shadow">
                    <h3 class="font-semibold">{{ $a->titre }}</h3>
                    <p class="text-sm text-gray-600">
                        {{ Str::limit(strip_tags($a->description), 200) }}
                    </p>
                </li>
            @endforeach
        </ul>
    @endif

    {{-- Académique --}}
    @if($academiques->count())
        <h2 class="text-xl font-semibold mb-4">Académique</h2>
        <ul class="space-y-2">
            @foreach($academiques as $ac)
                <li class="bg-white p-4 rounded shadow">
                    <h3 class="font-semibold">{{ $ac->titre }}</h3>
                    <p class="text-sm text-gray-600">
                        {{ Str::limit(strip_tags($ac->description), 200) }}
                    </p>
                </li>
            @endforeach
        </ul>
    @endif

    @if(!$pages->count() && !$actualites->count() && !$academiques->count())
        <p class="text-gray-500">Aucun résultat trouvé.</p>
    @endif

</div>
@endsection
