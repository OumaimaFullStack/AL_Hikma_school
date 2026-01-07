@extends('layout.app')
@section('title', $page->seo_title ?: $page->title)
@section('meta_description', $page->seo_description ?? '')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- Titre de page --}}
    <h1 class="text-3xl font-bold mb-8 text-[rgb(var(--primary))] text-center">
        {{ $page->title }}
    </h1>

    {{-- Contenu simple (si la page n’a pas de sections) --}}
    @if(empty($page->sections) || $page->sections->isEmpty())
        <div class="prose max-w-none">
            {!! $page->content !!}
        </div>
    @endif
        @if ($page->id==2)
            @include("components.news")
          @endif
        @if ($page->id==3)
            @include('components.galerie')
        @endif
       @if($page->id == 4 || $page->parent_id == 4)
           @include('components.academique')
        @endif


    {{-- Sections dynamiques --}}
    @if($page->sections && $page->sections->isNotEmpty())
        @include('pages.sections', ['sections' => $page->sections])
    @endif

</div>
@endsection
