@extends('layouts.main')
@section('title', 'Portofolio - Website Profile')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-purple-600 font-semibold tracking-wider">PORTOFOLIO</span>
            <h1 class="text-5xl font-bold mt-2 gradient-text">My Projects</h1>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Beberapa project yang pernah saya kerjakan selama perkuliahan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Project 1 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 gradient-bg flex items-center justify-center text-white text-6xl">🎓</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Laravel</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Sistem Informasi Akademik</h3>
                    <p class="text-gray-600 text-sm">Aplikasi web untuk manajemen data mahasiswa, nilai, dan jadwal perkuliahan.</p>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center text-white text-6xl">🛒</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-pink-600 bg-pink-100 px-3 py-1 rounded-full">E-Commerce</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Toko Online Sederhana</h3>
                    <p class="text-gray-600 text-sm">Website e-commerce dengan fitur keranjang, checkout, dan manajemen produk.</p>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white text-6xl">📋</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">CRUD</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Aplikasi To-Do List</h3>
                    <p class="text-gray-600 text-sm">Aplikasi manajemen tugas dengan fitur CRUD lengkap dan autentikasi user.</p>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center text-white text-6xl">📊</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Dashboard</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Dashboard Admin</h3>
                    <p class="text-gray-600 text-sm">Dashboard admin dengan grafik dan statistik menggunakan Chart.js.</p>
                </div>
            </div>

            <!-- Project 5 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white text-6xl">📰</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-orange-600 bg-orange-100 px-3 py-1 rounded-full">Blog</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Blog Pribadi</h3>
                    <p class="text-gray-600 text-sm">Platform blog dengan fitur posting, komentar, dan kategori artikel.</p>
                </div>
            </div>

            <!-- Project 6 -->
            <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-6xl">🌐</div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-indigo-600 bg-indigo-100 px-3 py-1 rounded-full">Website</span>
                    <h3 class="text-xl font-bold mt-3 mb-2">Company Profile</h3>
                    <p class="text-gray-600 text-sm">Website company profile dengan desain modern dan responsive.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection