@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4">
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
            Katalog <span class="text-indigo-600">UMKM</span> Digital
        </h1>
        <p class="text-lg text-gray-600">Silakan pilih akses masuk untuk melanjutkan</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
        <div class="bg-white border-2 border-transparent hover:border-indigo-600 rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 group">
            <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition-transform">
                🛡️
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-3">Admin</h2>
            <p class="text-gray-500 mb-8">Kelola produk UMKM Balangan.</p>
            {{-- Ubah link ke /login --}}
            <a href="/login" class="inline-block w-full text-center bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">
                Masuk sebagai Admin
            </a>
        </div>

        <div class="bg-white border-2 border-transparent hover:border-blue-500 rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 group">
            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition-transform">
                🛍️
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-3">User</h2>
            <p class="text-gray-500 mb-8">Lihat berbagai produk UMKM Balangan</p>
            {{-- Ubah link ke /login --}}
            <a href="/login" class="inline-block w-full text-center bg-blue-500 text-white font-bold py-3 rounded-xl hover:bg-blue-600 transition">
                Masuk sebagai User
            </a>
        </div>
    </div>


</div>
@endsection