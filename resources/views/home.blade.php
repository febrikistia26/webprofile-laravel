@extends('layouts.main')
@section('title', 'Home - Website Profile')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background Blobs -->
    <div class="blob w-96 h-96 bg-purple-300 top-20 -left-20 float" style="position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.5;"></div>
    <div class="blob w-96 h-96 bg-blue-300 bottom-20 -right-20 float" style="position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.5; animation-delay: 2s;"></div>

    <div class="container mx-auto px-6 py-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 fade-in">
                <span class="inline-block px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">👋 Welcome to my website</span>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
                    Hi, I'm <span class="gradient-text">Febriyani Kistianingrum</span>
                </h1>
                <p class="text-xl text-gray-600 leading-relaxed">
                    Mahasiswa Teknik Informatika Semester 5 yang passionate dalam web development, khususnya menggunakan <span class="font-semibold text-purple-600">Laravel</span>.
                </p>
                <div class="flex gap-4 pt-4">
                    <a href="/portofolio" class="px-8 py-3 gradient-bg text-white rounded-full font-semibold hover:shadow-xl hover:shadow-purple-300 transition transform hover:scale-105">Lihat Portofolio</a>
                    <a href="/contact" class="px-8 py-3 border-2 border-purple-600 text-purple-600 rounded-full font-semibold hover:bg-purple-600 hover:text-white transition">Hubungi Saya</a>
                </div>
            </div>
            <div class="flex justify-center fade-in">
                <div class="relative">
                    <div class="absolute inset-0 gradient-bg rounded-full blur-3xl opacity-30"></div>
                    <div class="relative w-80 h-80 gradient-bg rounded-full flex items-center justify-center text-white text-9xl font-bold shadow-2xl">
                        TI
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="card-hover p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-blue-50">
                <div class="text-4xl font-bold gradient-text">5+</div>
                <div class="text-gray-600 mt-2">Projects</div>
            </div>
            <div class="card-hover p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-blue-50">
                <div class="text-4xl font-bold gradient-text">3</div>
                <div class="text-gray-600 mt-2">Years Coding</div>
            </div>
            <div class="card-hover p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-blue-50">
                <div class="text-4xl font-bold gradient-text">10+</div>
                <div class="text-gray-600 mt-2">Technologies</div>
            </div>
            <div class="card-hover p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-blue-50">
                <div class="text-4xl font-bold gradient-text">100%</div>
                <div class="text-gray-600 mt-2">Commitment</div>
            </div>
        </div>
    </div>
</section>
@endsection