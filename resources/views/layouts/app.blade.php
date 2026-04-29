<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wadaca Cultural Boma</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-800">

    <!-- NAVBAR -->
    <header id="navbar" class="w-full bg-light shadow-sm fixed top-0 left-0 z-50 transition-all duration-300">
        <!-- TOP BAR -->
        <div class="bg-primary text-white text-sm">
            <div class="max-w-6xl mx-auto px-6 py-2 flex justify-between items-center">

                <!-- LEFT: CONTACT -->
                <div class="flex items-center gap-4 text-xs sm:text-sm">

                    <a href="tel:+255750766670" class="flex items-center gap-2 hover:text-gold transition">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        +255 750 766 670
                    </a>

                    <a href="mailto:info@wadaca.com"
                        class="hidden sm:flex items-center gap-2 hover:text-gold transition">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        info@wadaca.com
                    </a>

                </div>

                <!-- RIGHT: SOCIAL -->
                <div class="flex items-center gap-3">

                    <!-- INSTAGRAM -->
                    <a href="#" target="_blank"
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-pink-600 transition">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 fill-white">
                            <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243
                    5-5V7c0-2.757-2.243-5-5-5H7zm0 2h10c1.654 0 3 1.346 3 3v10c0
                    1.654-1.346 3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654 1.346-3
                    3-3zm5 2.5A5.5 5.5 0 1 0 17.5 12 5.507 5.507 0 0 0 12 6.5zm0
                    2A3.5 3.5 0 1 1 8.5 12 3.504 3.504 0 0 1 12 8.5zm4.75-2.75a1.25
                    1.25 0 1 0 1.25 1.25 1.251 1.251 0 0 0-1.25-1.25z" />
                        </svg>
                    </a>

                    <!-- FACEBOOK -->
                    <a href="#" target="_blank"
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-blue-600 transition">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 fill-white">
                            <path d="M22 12a10 10 0 1 0-11.5 9.9v-7h-2.5v-3h2.5V9.5c0-2.5
                    1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.3c-1.3
                    0-1.7.8-1.7 1.6V12h3l-.5 3h-2.5v7A10 10 0 0 0 22 12z" />
                        </svg>
                    </a>

                    <!-- TIKTOK -->
                    <a href="#" target="_blank"
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-black transition">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 fill-white">
                            <path d="M12.75 2h2.25a4.5 4.5 0 0 0 4.5 4.5v2.25a6.75 6.75
                    0 0 1-4.5-1.6875V15a6 6 0 1 1-6-6c.206
                    0 .408.01.607.03v2.27a3.75 3.75
                    0 1 0 3.143 3.7V2z" />
                        </svg>
                    </a>

                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- LOGO -->
            <h1 class="text-xl font-bold text-primary">
                WADACA
            </h1>

            <!-- NAV MENU -->
            <nav class="hidden md:flex items-center gap-8 font-medium text-primary">

                <a href="{{ route('home', app()->getLocale()) }}"
                    class="{{ request()->routeIs('home') ? 'text-secondary font-semibold border-b-2 border-secondary pb-1' : 'hover:text-secondary transition' }}">
                    {{ __('messages.home') }}
                </a>

                <a href="#" class="hover:text-secondary transition">
                    {{ __('messages.about') }}
                </a>

                <a href="{{ route('programs', app()->getLocale()) }}"
                    class="{{ request()->routeIs('programs') ? 'text-secondary font-semibold border-b-2 border-secondary pb-1' : 'hover:text-secondary transition' }}">
                    {{ __('messages.programs') }}
                </a>

                <a href="{{ route('gallery', app()->getLocale()) }}"
                    class="{{ request()->routeIs('gallery') ? 'text-secondary font-semibold border-b-2 border-secondary pb-1' : 'hover:text-secondary transition' }}">
                    {{ __('messages.gallery') }}
                </a>

                <a href="#" class="hover:text-secondary transition">
                    {{ __('messages.contact') }}
                </a>

                <!-- 🔥 LANGUAGE SWITCH (HAPA NDIPO PAWEKE) -->
                <div class="flex gap-2 ml-4">

                    <a href="{{ url('en') }}"
                        class="px-2 py-1 border rounded text-xs hover:bg-primary hover:text-white">
                        EN
                    </a>

                    <a href="{{ url('sw') }}"
                        class="px-2 py-1 border rounded text-xs hover:bg-primary hover:text-white">
                        SW
                    </a>

                </div>

            </nav>
        </div>

    </header>

    <!-- CONTENT -->
    <main class="w-full">
        @yield('content')
    </main>


    <footer class="bg-primary text-white pt-16 pb-8 mt-20">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10">

            <!-- BRAND -->
            <div>
                <h3 class="text-2xl font-bold">Wadaca Cultural Boma</h3>
                <p class="mt-4 text-gray-300 leading-relaxed">
                    {{ __('messages.footer_about') }}
                </p>
            </div>

            <!-- LINKS -->
            <div>
                <h4 class="text-lg font-semibold mb-4">{{ __('messages.quick_links') }}</h4>

                <ul class="space-y-2 text-gray-300">
                    <li><a href="{{ route('home', app()->getLocale()) }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('programs', app()->getLocale()) }}" class="hover:text-white">Programs</a>
                    </li>
                    <li><a href="{{ route('gallery', app()->getLocale()) }}" class="hover:text-white">Gallery</a></li>
                    <li><a href="#" class="hover:text-white">Contact</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div>
                <h4 class="text-lg font-semibold mb-4">{{ __('messages.contact_info') }}</h4>

                <div class="space-y-3 text-gray-300">

                    <p class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                        Endulen, Ngorongoro
                    </p>

                    <p class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                        +255 750 766 670
                    </p>

                    <a href="https://wa.me/255750766670" target="_blank"
                        class="flex items-center gap-2 hover:text-white">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        {{ __('messages.whatsapp') }}
                    </a>
                    <div class="mt-6 flex gap-4">

                        <!-- INSTAGRAM -->
                        <a href="#" target="_blank"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-pink-600 transition">
                            <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                                <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757
            2.243 5 5 5h10c2.757 0 5-2.243
            5-5V7c0-2.757-2.243-5-5-5H7zm0
            2h10c1.654 0 3 1.346 3 3v10c0
            1.654-1.346 3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654
            1.346-3 3-3zm5 2.5A5.5 5.5 0 1 0 17.5
            12 5.507 5.507 0 0 0 12 6.5zm0
            2A3.5 3.5 0 1 1 8.5 12 3.504
            3.504 0 0 1 12 8.5zm4.75-2.75a1.25
            1.25 0 1 0 1.25 1.25 1.251 1.251 0 0
            0-1.25-1.25z" />
                            </svg>
                        </a>

                        <!-- FACEBOOK -->
                        <a href="#" target="_blank"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-blue-600 transition">
                            <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                                <path d="M22 12a10 10 0 1 0-11.5
            9.9v-7h-2.5v-3h2.5V9.5c0-2.5
            1.5-3.9 3.8-3.9 1.1 0
            2.2.2 2.2.2v2.4h-1.3c-1.3
            0-1.7.8-1.7 1.6V12h3l-.5
            3h-2.5v7A10 10 0 0 0 22 12z" />
                            </svg>
                        </a>

                        <!-- TIKTOK -->
                        <a href="#" target="_blank"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-black transition">
                            <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                                <path d="M12.75 2h2.25a4.5 4.5 0 0 0
            4.5 4.5v2.25a6.75 6.75 0 0
            1-4.5-1.6875V15a6 6 0 1 1-6-6c.206
            0 .408.01.607.03v2.27a3.75 3.75
            0 1 0 3.143 3.7V2z" />
                            </svg>
                        </a>

                    </div>
                </div>
            </div>

        </div>

        <!-- BOTTOM -->
        <div class="border-t border-white/10 mt-10 pt-6 text-center text-gray-400 text-sm">
            © {{ date('Y') }} Wadaca Cultural Boma. All rights reserved.
        </div>
    </footer>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            lucide.createIcons();
        });
    </script>
</body>

</html>
