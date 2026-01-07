@extends('layout.app')

@section('title', 'Accueil')

@section('content')
@php
    $slides = is_array($accueil->slides ?? null) ? $accueil->slides : [];
@endphp

<section class="relative w-full h-screen overflow-hidden">

    @if(count($slides))
        <div class="swiper h-full">
            <div class="swiper-wrapper">

                @foreach($slides as $i => $slide)
                    @php
                        $heroImage = $slide['image'] ?? null;
                        $heroTitle = $slide['title'] ?? "Former les esprits\nbâtir l’avenir";
                        $heroSubtitle = $slide['subtitle'] ?? null;
                        $isFirst = $i === 0;

                        $src = $heroImage
                            ? asset('storage/' . $heroImage)
                            : asset('images/img1.webp');
                    @endphp

                    <div class="swiper-slide relative h-full">
                        <img
                            src="{{ $src }}"
                            class="absolute inset-0 w-full h-full object-cover"
                            alt="Accueil"
                            width="1920" height="1080"
                            decoding="async"
                            loading="{{ $isFirst ? 'eager' : 'lazy' }}"
                            fetchpriority="{{ $isFirst ? 'high' : 'auto' }}"
                        >

                        <div class="absolute inset-0 bg-black/40"></div>

                        <div class="relative z-10 flex flex-col items-start justify-end h-full p-12">
                            <h1 class="text-4xl md:text-5xl font-passion font-bold text-white ml-20">
                                {!! nl2br(e($heroTitle)) !!}
                            </h1>

                            @if(!empty($heroSubtitle))
                                <p class="mt-4 text-white/90 text-3xl ml-20 mb-5">
                                    {{ $heroSubtitle }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    @else
        <img
            src="{{ asset('images/img1.webp') }}"
            class="absolute inset-0 w-full h-full object-cover"
            alt="Accueil"
            width="1920" height="1080"
            decoding="async"
            loading="eager"
            fetchpriority="high"
        >
        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative z-10 flex flex-col items-start justify-end h-full p-12">
            <h1 class="text-4xl md:text-5xl font-passion font-bold text-white">
                Former les esprits<br>bâtir l’avenir
            </h1>
        </div>
    @endif
</section>
<!-- les sections de l'accueil -->
<div class="grid grid-cols-12">
    
    <div class="col-span-12 -mt-10 relative z-10 md:col-span-6 bg-[rgb(var(--primary))] p-8 text-white">
        <!-- Section 1-->
         <div class=" mt-10">
        <h3 class="text-2xl font-bold mb-4 font-passion ">Skilled Lectures</h3>
        <p class="text-base font-passion"> propose des conférences et interventions animées par des professionnels et des formateurs qualifiés,
             offrant aux élèves l’opportunité d’élargir leurs connaissances au-delà du cadre classique.
             Ces rencontres favorisent l’éveil intellectuel, le développement des compétences et l’ouverture sur le monde,
             tout en renforçant la motivation et la confiance des apprenants.</p>

        </div>
    </div>
    <!-- Section 2-->
    <div class="col-span-12 md:col-span-3 bg-[rgb(var(--secondary))] p-8 text-white">
        <h3 class="text-2xl font-bold mb-4 font-passion ">Scholarship facility</h3>
        <p class="text-base font-passion">soutient les élèves méritants à travers des programmes de bourses et d’accompagnement.
            Elle favorise l’accès à une éducation de qualité et encourage l’excellence scolaire.</p>
    </div>

    <!-- Section 3-->
    <div class="col-span-12 md:col-span-3 bg-white p-8 ">
        <h3 class="text-2xl font-bold mb-4 font-passion " >School Activities & Clubs</h3>
        <p  class="text-base font-passion">Des activités éducatives et ludiques pour développer les talents, la créativité et l’esprit d’équipe.</p>
    </div>
</div>

@if($about)
    <hr>
    <!-- les pages du nav -->
    <section id="a-propos" class="bg-gray-800;">
        <div class="w-full flex justify-center">
            <div class="max-w-5xl w-full">
                <h2 class="flex items-center gap-2 font-bold text-3xl mb-0 text-[rgb(var(--primary))] mt-12">
                    {{ $about->title }}
                    <span class="w-24 h-1 bg-[rgb(var(--secondary))] shrink-0"></span>
                </h2>
            </div>
        </div>
        @include('pages.sections', ['sections' => $about->sections])
    </section>
@endif
<section id="actualite" class="bg-gray-800;">
    <div class="w-full flex justify-center">
        <div class="max-w-5xl w-full">
            <h2 class="flex items-center gap-2 font-bold text-3xl mb-0 text-[rgb(var(--primary))] mt-12">
                Actualités & Annonces
                <span class="w-24 h-1 bg-[rgb(var(--secondary))] shrink-0"></span>
            </h2>
        </div>
    </div>
    <div class="w-full flex justify-center pb-16 mt-15">
        <div class="max-w-5xl w-full px-6">
            <x-actualites-list :limit="3" />
        </div>
    </div>
</section>
@endsection
