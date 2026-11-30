@extends('layouts.main')
@section('title', 'Contact - Website Profile')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-purple-600 font-semibold tracking-wider">KONTAK</span>
            <h1 class="text-5xl font-bold mt-2 gradient-text">Get In Touch</h1>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Punya pertanyaan atau ingin berkolaborasi? Jangan ragu untuk menghubungi saya!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-5xl mx-auto">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center space-x-4">
                    <div class="w-14 h-14 gradient-bg rounded-2xl flex items-center justify-center text-2xl">📧</div>
                    <div>
                        <h3 class="font-bold text-lg">Email</h3>
                        <p class="text-gray-600">email@example.com</p>
                    </div>
                </div>

                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center space-x-4">
                    <div class="w-14 h-14 gradient-bg rounded-2xl flex items-center justify-center text-2xl">📱</div>
                    <div>
                        <h3 class="font-bold text-lg">Phone</h3>
                        <p class="text-gray-600">+62 812-3456-7890</p>
                    </div>
                </div>

                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center space-x-4">
                    <div class="w-14 h-14 gradient-bg rounded-2xl flex items-center justify-center text-2xl">📍</div>
                    <div>
                        <h3 class="font-bold text-lg">Location</h3>
                        <p class="text-gray-600">Indonesia</p>
                    </div>
                </div>

                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center space-x-4">
                    <div class="w-14 h-14 gradient-bg rounded-2xl flex items-center justify-center text-2xl">💼</div>
                    <div>
                        <h3 class="font-bold text-lg">LinkedIn</h3>
                        <p class="text-gray-600">linkedin.com/in/username</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition" placeholder="Masukkan email Anda">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Subjek</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition" placeholder="Subjek pesan">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Pesan</label>
                        <textarea class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" class="w-full px-8 py-3 gradient-bg text-white rounded-xl font-semibold hover:shadow-xl hover:shadow-purple-300 transition transform hover:scale-105">Kirim Pesan 🚀</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection