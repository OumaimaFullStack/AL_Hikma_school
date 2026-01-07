@php
    $isPaginator = $actualites instanceof \Illuminate\Contracts\Pagination\Paginator
        || $actualites instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
@endphp

@if(count($actualites) === 0)
    <p class="text-gray-600">Aucune actualité.</p>
@else
    <div class="grid grid-cols-1  md:grid-cols-2 {{ $cols }} gap-20">
        @foreach($actualites as $item)
            <article class="overflow-hidden">
                @php
                    $firstImage = $item->images[0] ?? null;
                @endphp
                @if($firstImage)
                    <img src="{{ asset('storage/'.$firstImage) }}" class="w-80 h-80 object-cover shadow-lg" alt="{{ $item->titre }}" width="320" height="320" loading="eager" fetchpriority="high" decoding="async"/>

                @endif

                <div class="p-4">
                    <h3 class="font-semibold text-lg">
                        {{ $item->titre }}
                    </h3>

                    @if($item->description)
                        <div class="text-gray-700 mt-3 line-clamp-3">
                            {!! $item->description !!}
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    @if($isPaginator)
        <div class="mt-8">
            {{ $actualites->links() }}
        </div>
    @endif
@endif
