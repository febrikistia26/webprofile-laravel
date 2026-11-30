@extends('layouts.main')
@section('title', 'About - Website Profile')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-purple-600 font-semibold tracking-wider">TENTANG SAYA</span>
            <h1 class="text-5xl font-bold mt-2 gradient-text">Who Am I?</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="absolute inset-0 gradient-bg rounded-3xl transform rotate-6 opacity-20"></div>
                <div class="relative bg-white p-6 rounded-3xl shadow-xl">
                    <div class="w-full h-72 rounded-2xl overflow-hidden">
                        <img src="{{ asset('images/1. jpeg') }}" alt="Foto Profil" class="w-full h-full object-cover object-center">
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h2 class="text-3xl font-bold text-gray-800">Mahasiswa Teknik Informatika</h2>
                <p class="text-gray-600 leading-relaxed">
                    Halo! Saya adalah mahasiswa <span class="font-semibold text-purple-600">Teknik Informatika semester 5</span> yang memiliki passion besar di bidang pengembangan web. Saya senang mempelajari teknologi baru dan membangun aplikasi yang bermanfaat.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Website ini dibuat sebagai bagian dari tugas <span class="font-semibold text-purple-600">Praktikum Pemrograman Internet 2</span> menggunakan framework Laravel 12.
                </p>

                <div class="space-y-4 pt-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="font-semibold">Laravel</span><span class="text-purple-600">85%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2"><div class="gradient-bg h-2 rounded-full" style="width: 85%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="font-semibold">PHP</span><span class="text-purple-600">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2"><div class="gradient-bg h-2 rounded-full" style="width: 80%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="font-semibold">MySQL</span><span class="text-purple-600">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2"><div class="gradient-bg h-2 rounded-full" style="width: 75%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="font-semibold">HTML/CSS</span><span class="text-purple-600">90%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2"><div class="gradient-bg h-2 rounded-full" style="width: 90%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection