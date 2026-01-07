@extends('layout.app')
@section('title', 'Contact')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <h2 class="text-center text-[rgb(var(--primary))] text-2xl md:text-3xl mb-10 font-bold">
        Nous Contacter
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
        {{-- Coordonnées --}}
        <div class="bg-white rounded-xl p-8 shadow">
            <h3 class="font-bold text-[rgb(var(--secondary))] text-xl mb-6">Nos Coordonnées</h3>

            <div class="space-y-4 text-gray-700">
                <p><span class="font-semibold">Téléphone :</span> 06010104327</p>
                <p><span class="font-semibold">Email :</span> AlHikmaschool@gmail.com</p>
                <p><span class="font-semibold">Adresse :</span> Quartier les palmiers,Rue Mohamed Bahi Casablanca</p>
            </div>
        </div>

        {{-- Formulaire --}}
        <form method="POST"  action="{{ route('contact.send') }}" class="bg-gray-800 p-8 rounded-xl shadow space-y-6">
            @csrf

            <div>
                <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}"
                       class="w-full bg-gray-50 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none" />
                @error('nom')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                       class="w-full bg-gray-50 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none" />
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <input type="text" name="telephone" placeholder="Téléphone" value="{{ old('telephone') }}"
                       class="w-full bg-gray-50 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none" />
            </div>

            <div>
                <textarea name="message" placeholder="Message"
                          class="w-full bg-gray-50 rounded-lg p-3 h-32 focus:ring-2 focus:ring-black outline-none">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div>
                @push('scripts')
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                @endpush

                <div class="g-recaptcha " data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                @error('captcha')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
           <button type="submit"
                    class="w-full bg-white text-gray-800 font-semibold py-3 rounded-lg shadow hover:bg-gray-200 transition">
                Envoyer
            </button>
            @error('form')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
                @if(session('success'))
                <p class="text-green-500 text-sm">{{ session('success') }}</p>
            @endif

        </form>
    </div>
    <div>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2739.663761613568!2d-7.634744225267736!3d33.58058924248934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d2c0e47d6aa7%3A0xc64418ce88d87dff!2sRue%20Mohamed%20Bahi%2C%20Casablanca!5e1!3m2!1sen!2sma!4v1767361479679!5m2!1sen!2sma"allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-96 mt-8"></iframe>
    </div>
</div>
@endsection
