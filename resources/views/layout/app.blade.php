<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Passion+One:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@7/css/flag-icons.min.css">


    @php use Illuminate\Support\Facades\Storage; @endphp
    @if(!empty($lcpImage))
        <link rel="preload" as="image" href="{{ Storage::url($lcpImage) }}" fetchpriority="high">
    @endif

    <title>
        @isset($page)
            {{ $page->seo_title ?? $page->title ?? 'Al Hikma Ecole' }}
        @else
            @yield('title', 'Al Hikma Ecole')
        @endisset
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>

<body class="flex flex-col min-h-screen bg-gray-50">
    @include('partials.navtop')
    @include('partials.navbar')

    <main class="grow mb-4">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
