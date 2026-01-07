<nav class="bg-white px-6 relative">
  <div class="max-w-6xl mx-auto h-full flex items-center justify-between py-3">


    <a href="{{ route('acceuil') }}" class="flex items-center">
      <img src="{{ asset('images/LOGO.png') }}" alt="AL-Hikma" class="h-16 w-auto object-contain" width="128" height="64" loading="eager" fetchpriority="high" decoding="async"/>

    </a>

    <!-- Burger (mobile) -->
    <button
      id="navToggle"
      class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-[rgb(var(--primary))] hover:bg-gray-100"
      aria-controls="mobileMenu"
      aria-expanded="false"
      type="button"
    >
      <!-- Icon burger -->
      <svg id="iconOpen" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>

      <!-- Icon close -->
      <svg id="iconClose" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Menu (desktop) -->
    <ul class="hidden md:flex items-center justify-center mt-3 mx-auto space-x-16 text-[rgb(var(--primary))] font-bold font-poppins">
    @foreach($navPages as $p)
        @if($p->slug === 'academique')
            <li class="relative">
    <div class="flex items-center gap-1">

        {{-- TEXTE = lien normal --}}
        <a href="{{ route('pages.show', $p->slug) }}" class="leading-none">
            {{ $p->title }}
        </a>

        {{-- ICÔNE = toggle --}}
        <details class="relative">
            <summary class="list-none cursor-pointer p-1 flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/>
                </svg>
            </summary>

            {{-- DROPDOWN --}}
            <ul class="absolute left-0 top-full mt-3 w-52 bg-blue-800 shadow-lg border z-50 text-white font-semibold rounded-md overflow-hidden">
                <li>
                    <a class="block px-4 py-2 hover:bg-blue-900"
                       href="{{ route('pages.show', 'academique-primaire') }}">
                        Primaire
                    </a>
                </li>
                <li>
                    <a class="block px-4 py-2 hover:bg-blue-900"
                       href="{{ route('pages.show', 'academique-college') }}">
                        Collège
                    </a>
                </li>
                <li>
                    <a class="block px-4 py-2 hover:bg-blue-900"
                       href="{{ route('pages.show', 'academique-lycee') }}">
                        Lycée
                    </a>
                </li>
            </ul>
        </details>

    </div>
</li>

    
        @else
            <li>
                <a href="{{ route('pages.show', $p->slug) }}">{{ $p->title }}</a>
            </li>
        @endif

    @endforeach

    <li><a href="{{ route('contact') }}" class="leading-none">Contact</a></li>
</ul>


  </div>

  <!-- Mobile dropdown menu -->
  <div id="mobileMenu" class="md:hidden hidden border-t">
    <ul class="flex flex-col py-3 space-y-2 text-[rgb(var(--primary))] font-medium">
      <li><a href="#a-propos" class="block px-2 py-2">A propos</a></li>
       @foreach($navPages as $p)
      <a href="{{ route('pages.show', $p->slug) }}">{{ $p->title }}</a>
      @endforeach
      <li><a href="{{ route('contact')}}" class="block px-2 py-2">Contact</a></li>
    </ul>
  </div>
</nav>

<script>
  const btn = document.getElementById('navToggle');
  const menu = document.getElementById('mobileMenu');
  const iconOpen = document.getElementById('iconOpen');
  const iconClose = document.getElementById('iconClose');

  btn.addEventListener('click', () => {
    const isOpen = !menu.classList.contains('hidden');

    menu.classList.toggle('hidden');
    iconOpen.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');

    btn.setAttribute('aria-expanded', String(!isOpen));
  });
</script>
