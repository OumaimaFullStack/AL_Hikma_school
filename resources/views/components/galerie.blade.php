@php
    use App\Models\Galerie;
    $galeries = Galerie::latest()->paginate(6);
@endphp

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">

        @foreach ($galeries as $index => $galerie)
            @if (!empty($galerie->images) && isset($galerie->images[0]))
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    

                    <img
                        src="{{ asset('storage/' . $galerie->images[0]) }}"
                        alt="{{ $galerie->titre }}"
                        class="h-80 w-full object-cover transform group-hover:scale-110 transition duration-300"
                        width="1200"
                        height="800"
                        decoding="async"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                    >
                    <h2 class="mb-5 font-bold text-xl text-center mt-5">
                        {{ $galerie->titre }}
                    </h2>
                </div>
            @endif
        @endforeach

    </div>

    <div class="mt-8">
        {{ $galeries->links() }}
    </div>
</div>
