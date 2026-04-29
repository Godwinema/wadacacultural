@extends('layouts.app')

@section('content')
    <!-- HERO BANNER -->
    <section class="relative h-[50vh] w-full flex items-center justify-center text-center text-white">

        <img src="{{ asset('images/gallery/gallery_banner.jpg') }}" class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 px-6 reveal">
            <h1 class="text-4xl md:text-5xl font-bold">
                Gallery
            </h1>
            <p class="mt-4 text-gray-200 max-w-xl mx-auto">
                Moments from Wadaca Cultural Boma – Maasai & Datoga experiences.
            </p>
        </div>

    </section>

    <!-- GRID -->
    <section class="py-16 bg-white reveal">
        <div class="max-w-6xl mx-auto px-6">

            <!-- FILTER -->
            <div class="flex flex-wrap justify-center gap-4 mb-10">
                <button onclick="filterGallery('all', this)" class="filter-btn active">All</button>
                <button onclick="filterGallery('dance', this)" class="filter-btn">Dance</button>
                <button onclick="filterGallery('lifestyle', this)" class="filter-btn">Lifestyle</button>
                <button onclick="filterGallery('crafts', this)" class="filter-btn">Crafts</button>
            </div>

            <!-- IMAGES -->
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">

                @php
                    $images = [
                        ['src' => asset('images/gallery/1.jpg'), 'category' => 'dance'],
                        ['src' => asset('images/gallery/2.jpg'), 'category' => 'lifestyle'],
                        ['src' => asset('images/gallery/3.jpg'), 'category' => 'dance'],
                        ['src' => asset('images/gallery/4.jpg'), 'category' => 'crafts'],
                        ['src' => asset('images/gallery/5.jpg'), 'category' => 'lifestyle'],
                        ['src' => asset('images/gallery/6.jpg'), 'category' => 'dance'],
                    ];
                @endphp

                @foreach ($images as $index => $img)
                    <img src="{{ $img['src'] }}" loading="lazy" data-category="{{ $img['category'] }}"
                        onclick="openModal({{ $index }})"
                        class="gallery-item gallery-show w-full h-64 object-cover rounded-lg cursor-pointer transition hover:scale-105">
                @endforeach

            </div>

        </div>
    </section>

    <!-- MODAL -->
    <div id="modalBackdrop" class="fixed inset-0 bg-black/90 hidden items-center justify-center z-50">

        <button onclick="closeModal()" class="absolute top-6 right-8 text-white text-4xl">&times;</button>

        <button onclick="prevImage()" class="absolute left-6 text-white text-4xl">&#10094;</button>

        <img id="modalImage" class="max-h-[80vh] w-auto rounded-lg select-none" style="touch-action: none; cursor: grab;">

        <button onclick="nextImage()" class="absolute right-6 text-white text-4xl">&#10095;</button>

    </div>

    <!-- SEND DATA TO JS -->
    <script>
        window.galleryImages = @json($images);
    </script>
@endsection
