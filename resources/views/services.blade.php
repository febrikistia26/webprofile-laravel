@extends('layouts.main')
@section('title', 'Services - Website Profile')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-purple-600 font-semibold tracking-wider">LAYANAN</span>
            <h1 class="text-5xl font-bold mt-2 gradient-text">What I Offer</h1>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Beberapa layanan yang saya tawarkan berdasarkan keahlian yang saya miliki.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">🌐</div>
                <h3 class="text-2xl font-bold mb-3">Web Development</h3>
                <p class="text-gray-600 leading-relaxed">Membangun website dinamis dan responsif menggunakan Laravel dengan arsitektur MVC yang terstruktur.</p>
            </div>

            <!-- Card 2 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">🗄️</div>
                <h3 class="text-2xl font-bold mb-3">Database Design</h3>
                <p class="text-gray-600 leading-relaxed">Merancang struktur database MySQL yang efisien, ternormalisasi, dan mudah di-maintain.</p>
            </div>

            <!-- Card 3 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">🎨</div>
                <h3 class="text-2xl font-bold mb-3">UI/UX Design</h3>
                <p class="text-gray-600 leading-relaxed">Membuat tampilan antarmuka yang modern, user-friendly, dan responsive di semua perangkat.</p>
            </div>

            <!-- Card 4 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">📱</div>
                <h3 class="text-2xl font-bold mb-3">Responsive Design</h3>
                <p class="text-gray-600 leading-relaxed">Memastikan website tampil sempurna di desktop, tablet, maupun smartphone.</p>
            </div>

            <!-- Card 5 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">⚡</div>
                <h3 class="text-2xl font-bold mb-3">Performance</h3>
                <p class="text-gray-600 leading-relaxed">Optimasi kecepatan website dengan caching, lazy loading, dan best practices.</p>
            </div>

            <!-- Card 6 -->
            <div class="card-hover bg-white p-8 rounded-3xl shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 gradient-bg opacity-10 rounded-bl-full"></div>
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-3xl mb-6">🔒</div>
                <h3 class="text-2xl font-bold mb-3">Security</h3>
                <p class="text-gray-600 leading-relaxed">Implementasi keamanan web seperti CSRF protection, SQL injection prevention, dan lainnya.</p>
            </div>
        </div>
    </div>
</section>
@endsection