@php
    use Illuminate\Support\Facades\Storage;
@endphp

@forelse($sections as $i => $section)
    @php
        $hasImages = is_array($section->images) && count($section->images) > 0;
        $image = $hasImages ? $section->images[0] : null;

        // Une seule image LCP (la première)
        $isLcp = ($i === 0 && !empty($image));
    @endphp

    <section class="w-full mb-12 flex justify-center">

        {{-- IMAGE À GAUCHE --}}
        @if($section->layout_type === 'image_left')
            <div class="flex flex-col md:flex-row gap-10 items-center max-w-7xl w-full">

                @if($image)
                    <div class="w-full md:w-[450px] h-[400px] overflow-hidden">
                        <img
                            src="{{ Storage::url($image) }}"
                            alt="{{ $section->title ?? 'Image de section' }}"
                            class="w-full h-full object-cover"
                            width="450"
                            height="400"
                            @if($isLcp)
                                fetchpriority="high"
                                loading="eager"
                                decoding="sync"
                            @else
                                loading="lazy"
                                decoding="async"
                            @endif
                        >
                    </div>
                @endif

                <div class="flex-1 prose max-w-none">
                    @if(!empty($section->title))
                        <h2 class="mb-6 font-bold text-2xl">{{ $section->title }}</h2>
                    @endif

                    <div class="py-6">
                        {!! $section->content !!}
                    </div>
                </div>
            </div>

        {{-- IMAGE À DROITE --}}
        @elseif($section->layout_type === 'image_right')
            <div class="flex flex-col md:flex-row gap-10 items-center max-w-7xl w-full">

                <div class="flex-1 prose max-w-none">
                    @if(!empty($section->title))
                        <h2 class="mb-6 font-bold text-2xl">{{ $section->title }}</h2>
                    @endif

                    <div class="py-6 ml-30">
                        {!! $section->content !!}
                    </div>
                </div>

                @if($image)
                    <div class="w-full md:w-[450px] h-[400px] overflow-hidden">
                        <img
                            src="{{ Storage::url($image) }}"
                            alt="{{ $section->title ?? 'Image de section' }}"
                            class="w-full h-full object-cover"
                            width="450"
                            height="400"
                            @if($isLcp)
                                fetchpriority="high"
                                loading="eager"
                                decoding="sync"
                            @else
                                loading="lazy"
                                decoding="async"
                            @endif
                        >
                    </div>
                @endif
            </div>

        {{-- PAR DÉFAUT --}}
        @else
            <div class="max-w-4xl w-full prose max-w-none">
                @if(!empty($section->title))
                    <h2 class="mb-6 font-bold text-2xl">{{ $section->title }}</h2>
                @endif

                {!! $section->content !!}
            </div>

            @if($hasImages)
                <div class="mt-6 flex flex-wrap gap-4 justify-center">
                    @foreach(array_slice($section->images, 0, 4) as $img)
                        <img
                            src="{{ Storage::url($img) }}"
                            alt="{{ $section->title ?? 'Image de section' }}"
                            class="w-40 h-40 object-cover rounded-lg"
                            width="160"
                            height="160"
                            loading="lazy"
                            decoding="async"
                        >
                    @endforeach
                </div>
            @endif
        @endif

    </section>
@empty
    <p class="text-center text-gray-500">Aucune section.</p>
@endforelse
