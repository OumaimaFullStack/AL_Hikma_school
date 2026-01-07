@php
    use App\Models\Academique;

    // Slug de la page courante
    $slug = $page->slug;

    // Mapping slug -> niveau
    $map = [
        'academique-primaire' => 'primaire',
        'academique-college'  => 'college',
        'academique-lycee'    => 'lycee',
    ];

    $niveau = $map[$slug] ?? null;

    // Requête
    $academiques = $niveau
        ? Academique::where('niveau', $niveau)->latest()->get()
        : Academique::latest()->get(); // page parent : tout afficher
@endphp

<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($academiques as $academique)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                {{-- Image --}}
                @if(!empty($academique->images) && isset($academique->images[0]))
    <img
        src="{{ Storage::url($academique->images[0]) }}"
        class="h-48 w-full object-cover"
        alt="{{ $academique->titre }}"
    >
@endif

                <div class="p-5">
                    <h3 class="text-lg font-semibold mb-2">
                        {{ $academique->titre }}
                    </h3>

                    {{-- Description HTML --}}
                    <div class="text-gray-600 text-sm  prose prose-sm max-w-none">
                        {!! $academique->description !!}
                    </div>
                </div>

            </div>
        @empty
            <p class="text-gray-500">Aucun contenu disponible.</p>
        @endforelse
    </div>
</div>
