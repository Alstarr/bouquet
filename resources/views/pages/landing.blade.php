@extends('layouts.app')

@section('title', 'Toko Bouquet - Home')

@section('content')

{{-- ==================== HERO SECTION ==================== --}}
<section id="hero" class="relative h-[80vh] flex items-center justify-center overflow-hidden">
    {{-- Background Layer with Dynamic Image --}}
    <div class="absolute inset-0">
        <div
            {{-- Mengganti style inline dengan kelas Tailwind untuk background --}}
            class="w-full h-full bg-cover bg-center"
            style="background-image: url('{{ asset('img/hero/Banner.jpeg') }}');"
        >
        </div>
        {{-- Overlay & Backdrop Blur --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
    </div>

    {{-- Content Layer (Foreground) --}}
    <div class="relative z-10 text-center text-white p-4 sm:p-6">
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-black tracking-tight mb-4 drop-shadow-2xl">
            {{-- Mengubah font-extrabold menjadi font-black untuk dampak visual yang lebih kuat --}}
            Flowers, Money & Snack Bouquet
        </h1>
        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-3xl mx-auto font-light leading-relaxed">
            {{-- Menambahkan font-light agar tidak terlalu berat --}}
            Pilihan Hadiah Sempurna. Pengambilan dan Pengiriman Gratis Tersedia.
        </p>
        <a href="#categories"
           class="inline-block bg-yellow-500 text-gray-900 px-10 py-3 rounded-full font-bold uppercase tracking-wider shadow-xl hover:bg-yellow-400 transform hover:scale-105 transition duration-300 ease-in-out focus:outline-none focus:ring-4 focus:ring-yellow-500 focus:ring-opacity-50">
           {{-- Menggunakan warna Tailwind standar (yellow-500) untuk konsistensi --}}
           Shop Now
        </a>
    </div>
</section>

{{-- --- --}}

{{-- ==================== CATEGORIES SECTION ==================== --}}
<section id="categories" class="py-16 md:py-24 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 dark:text-white">
                Koleksi Kategori
            </h2>
            <p class="text-base text-gray-500 dark:text-gray-400 mt-2">
                Pilih dari jenis buket terpopuler kami
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 lg:gap-10">
            {{-- Category Card Component --}}
            @php
                $categories = [
                    ['title' => 'Flowers Bouquet', 'image' => asset('img/categories/fb2.jpg'), 'link' => '#flowers'],
                    ['title' => 'Money Bouquet', 'image' => asset('img/categories/mb7.jpg'), 'link' => '#money'],
                    ['title' => 'Snack Bouquet', 'image' => asset('img/categories/sb10.jpg'), 'link' => '#snack'],
                ];
            @endphp

            @foreach ($categories as $category)
            <a href="{{ $category['link'] }}" class="block">
                <div class="relative rounded-xl overflow-hidden shadow-xl hover:shadow-2xl group transition-shadow duration-300 cursor-pointer">
                    {{-- Image --}}
                    <img src="{{ $category['image'] }}"
                         alt="{{ $category['title'] }}"
                         class="w-full h-72 object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-in-out">
                    
                    {{-- Overlay Content --}}
                    <div
                        class="absolute inset-0 bg-black/40 flex items-center justify-center transition-all duration-300 group-hover:bg-black/60">
                        <h3 class="text-white text-2xl font-bold tracking-wide transform translate-y-1 group-hover:translate-y-0 transition-transform duration-300">
                            {{ $category['title'] }}
                        </h3>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- --- --}}

{{-- ==================== BANNER SECTION ==================== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 mb-20 mt-10">
    <div class="grid md:grid-cols-2 gap-8">
        {{-- Banner 1 --}}
        <a href="#link-banner-1" aria-label="Lihat Penawaran Spesial Bouquet 1">
            <img src="{{ asset('img/banner/banner-1.jpg') }}"
                 alt="Promosi Bouquet Banner 1"
                 class="rounded-2xl shadow-xl w-full h-72 object-cover object-center transform hover:scale-[1.02] transition-transform duration-500 ease-in-out border-4 border-transparent hover:border-yellow-500">
        </a>

        {{-- Banner 2 --}}
        <a href="#link-banner-2" aria-label="Lihat Penawaran Spesial Bouquet 2">
            <img src="{{ asset('img/banner/banner-2.jpg') }}"
                 alt="Promosi Bouquet Banner 2"
                 class="rounded-2xl shadow-xl w-full h-72 object-cover object-center transform hover:scale-[1.02] transition-transform duration-500 ease-in-out border-4 border-transparent hover:border-yellow-500">
        </a>
    </div>
</section>

@endsection