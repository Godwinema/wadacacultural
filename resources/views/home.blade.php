@extends('layouts.app')

@section('content')
    <!-- HERO -->
    <section class="relative h-screen w-full">
        <img src="{{ asset('images/hero.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/70"></div>

        <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-6 text-white">
            <h1 class="text-3xl sm:text-4xl md:text-6xl lg:text-7xl font-extrabold reveal">
                {{ __('messages.hero_title') }}
            </h1>

            <p class="mt-6 text-lg md:text-xl max-w-2xl text-gray-200 reveal">
                {{ __('messages.hero_desc') }}
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-4 reveal">
                <a href="#" class="bg-secondary px-6 py-3 rounded-lg">{{ __('messages.visit_us') }}</a>
                <a href="#" class="border px-6 py-3 rounded-lg">{{ __('messages.contact_btn') }}</a>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="py-20 bg-light">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <!-- IMAGE -->
            <div class="reveal">
                <img src="{{ asset('images/Maasai_cultural_life.jpg') }}" alt="Maasai cultural life Tanzania"
                    class="rounded-xl shadow-lg object-cover w-full h-[400px]">
            </div>

            <!-- TEXT -->
            <div>

                <h2 class="text-3xl md:text-4xl font-bold text-primary reveal">
                    About Wadaca Cultural Boma
                </h2>

                <p class="mt-6 text-gray-700 leading-relaxed reveal">
                    Wadaca Cultural Boma is a registered cultural group established in 2008,
                    located in Endulen, Ngorongoro. The group brings together Maasai and Datoga
                    communities to preserve and showcase authentic indigenous traditions.
                </p>

                <p class="mt-4 text-gray-700 leading-relaxed reveal">
                    Visitors experience traditional dances, cultural exhibitions, local crafts,
                    and real-life demonstrations of indigenous lifestyles, making Wadaca a unique
                    cultural destination between Manyara, Ngorongoro, and Serengeti.
                </p>

                <div class="mt-6 reveal">
                    <a href="#"
                        class="inline-block bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-secondary transition">
                        Learn More
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- PROGRAMS SECTION -->

    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <!-- TITLE -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-primary reveal">
                    {{ __('messages.programs_title') }}
                </h2>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto reveal">
                    {{ __('messages.programs_desc') }}
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">

                <!-- CARD 1 -->
                <a href="{{ route('programs', app()->getLocale()) }}"
                    class="bg-light rounded-xl shadow hover:shadow-lg transition overflow-hidden reveal block">
                    <img src="{{ asset('images/dance_cultural.jpg') }}" class="w-full h-52 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-primary">{{ __('messages.program_dance') }}</h3>
                        <p class="mt-3 text-gray-600">
                            {{ __('messages.program_dance_desc') }}
                        </p>
                    </div>
                </a>

                <!-- CARD 2 -->
                <a href="{{ route('programs', app()->getLocale()) }}"
                    class="bg-light rounded-xl shadow hover:shadow-lg transition overflow-hidden reveal block">
                    <img src="{{ asset('images/traditional_house.jpg') }}" class="w-full h-52 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-primary">{{ __('messages.program_lifestyle') }}</h3>
                        <p class="mt-3 text-gray-600">
                            {{ __('messages.program_lifestyle_desc') }}
                        </p>
                    </div>
                </a>

                <!-- CARD 3 -->
                <a href="{{ route('programs', app()->getLocale()) }}"
                    class="bg-light rounded-xl shadow hover:shadow-lg transition overflow-hidden reveal block">
                    <img src="{{ asset('images/hand_craft.jpg') }}" class="w-full h-52 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-primary">{{ __('messages.program_crafts') }}</h3>
                        <p class="mt-3 text-gray-600">
                            {{ __('messages.program_crafts_desc') }}
                        </p>
                    </div>
                </a>

            </div>

            <div class="text-center mt-12 reveal">
                <a href="{{ route('programs', app()->getLocale()) }}" class="bg-primary text-white px-8 py-3 rounded-lg">
                    {{ __('messages.view_all_programs') }}
                </a>
            </div>

        </div>
    </section>

    <!-- GALLERY SECTION -->

    <section class="py-20 bg-light">
        <div class="max-w-6xl mx-auto px-6">
            <!-- TITLE -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-primary reveal">
                    {{ __('messages.gallery_title') }}
                </h2>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto reveal">
                    {{ __('messages.gallery_desc') }}
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 reveal">
                <img src="{{ asset('images/gallery/1.jpg') }}" class="rounded-lg">
                <img src="{{ asset('images/gallery/2.jpg') }}" class="rounded-lg">
                <img src="{{ asset('images/gallery/3.jpg') }}" class="rounded-lg">
                <img src="{{ asset('images/gallery/4.jpg') }}" class="rounded-lg">
                <img src="{{ asset('images/gallery/5.jpg') }}" class="rounded-lg">
                <img src="{{ asset('images/gallery/6.jpg') }}" class="rounded-lg">
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('gallery', app()->getLocale()) }}" class="bg-primary text-white px-8 py-3 rounded-lg">
                    {{ __('messages.view_gallery') }}
                </a>
            </div>

        </div>
    </section>
    <!-- CONTACT SECTION -->
    <section class="py-20 bg-primary text-white">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <!-- LEFT: TEXT -->
            <div class="reveal">
                <h2 class="text-3xl md:text-4xl font-bold">
                    Visit Wadaca Cultural Boma
                </h2>

                <p class="mt-6 text-gray-200 leading-relaxed">
                    Located in Endulen, Ngorongoro, along the road from Olduvai to Serengeti.
                    Experience authentic Maasai and Datoga traditions in a real cultural setting.
                </p>

                <div class="mt-6 space-y-2 text-gray-200">
                    <p class="flex items-center gap-2 text-gray-200">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                        Endulen, Ngorongoro
                    </p>
                    <p class="flex items-center gap-2 text-gray-200">
                        <i data-lucide="clock" class="w-5 h-5"></i>
                        Open daily
                    </p>
                </div>

                <!-- WHATSAPP BUTTON -->
                <div class="mt-8">
                    <a href="https://wa.me/255750766670" target="_blank"
                        class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 px-6 py-3 rounded-lg font-semibold transition">

                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        Chat on WhatsApp
                    </a>
                </div>
            </div>

            <!-- RIGHT: MAP -->
            <div class="reveal">
                <iframe src="https://www.google.com/maps?q=Endulen,Ngorongoro&output=embed"
                    class="w-full h-[350px] rounded-xl border-0">
                </iframe>
            </div>

        </div>
    </section>
@endsection
