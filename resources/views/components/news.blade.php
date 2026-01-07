@php
    use App\Models\Actualite;

    $actualites = Actualite::latest()->get();
@endphp

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($actualites as $actualite)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                {{-- Image (first image only) --}}
                @if (!empty($actualite->images) && isset($actualite->images[0]))
                    <img
                        src="{{ asset('storage/' . $actualite->images[0]) }}"
                        alt="{{ $actualite->titre }}"
                        class="h-48 w-full object-cover"
                         loading="eager"
                        decoding="async"
                        fetchpriority="high"
                    >
                @endif

                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">
                        {{ $actualite->titre }}
                    </h3>

                    <p class="text-gray-600 text-sm line-clamp-3">
                        {!! $actualite->description !!}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No news found.</p>
        @endforelse
    </div>
</div>
