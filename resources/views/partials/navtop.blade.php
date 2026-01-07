<div class="bg-[rgb(var(--primary))] h-auto md:h-16 flex flex-col md:flex-row items-center md:justify-around justify-center gap-2 md:gap-0 px-3 md:px-6 py-2 md:py-0">
  <p class="text-white font-semibold hidden md:block">
    Une éducation fondée sur les valeurs et le savoir
  </p>

    <form action="{{ route('search') }}" method="GET"
      class="flex items-center bg-white rounded-md overflow-hidden h-7 md:h-8 w-full md:w-auto">

    <button type="submit"
            class="bg-[rgb(var(--secondary))] text-white px-2 md:px-4 h-full flex items-center justify-center hover:bg-green-900">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-4 w-4 md:h-5 md:w-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m21 21-4.35-4.35m0 0a7.5 7.5 0 1 0-10.607-10.607 7.5 7.5 0 0 0 10.607 10.607Z"/>
        </svg>
    </button>

    <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Rechercher..."
        class="w-full md:w-64 px-2 md:px-4 py-1 md:py-2 text-sm md:text-base focus:outline-none"
        required
    />
</form>

<div class="lang-switcher">
    {{-- English --}}
    <a href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}"
       hreflang="en" rel="alternate" title="English">
        <span class="fi fi-gb"></span>
    </a>

    {{-- Français --}}
    <a href="{{ LaravelLocalization::getLocalizedURL('fr', null, [], true) }}"
       hreflang="fr" rel="alternate" title="Français">
        <span class="fi fi-fr"></span>
    </a>
</div>


  <!--icone de fb et insta -->
  <div class="flex items-center gap-1 md:gap-2">
    <a href="#" class="text-white">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M22.675 0h-21.35C.597 0 0 .597 0 1.326v21.348C0 23.403.597 24 1.326 24h11.495v-9.294H9.691V11.01h3.13V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24h-1.918c-1.504 0-1.796.715-1.796 1.763v2.31h3.587l-.467 3.696h-3.12V24h6.116C23.403 24 24 23.403 24 22.674V1.326C24 .597 23.403 0 22.675 0z"/>
      </svg>
    </a>

    <a href="#" class="text-white">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 md:h-6 md:w-6 text-white"
           fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
        <circle cx="12" cy="12" r="4" />
        <circle cx="17" cy="7" r="1" />
      </svg>
    </a>
  </div>
</div>
