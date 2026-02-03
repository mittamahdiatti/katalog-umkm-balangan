@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-blue-100 to-white px-4">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md border border-blue-50">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Buat Akun</h2>
        <p class="text-gray-400 mb-8">Bergabunglah dengan komunitas UMKM kami.</p>

        <form action="#" method="GET" class="space-y-4">
            <input type="text" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none" placeholder="Nama Lengkap">
            <input type="email" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none" placeholder="Email Aktif">
            <input type="password" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none" placeholder="Password Baru">
            
            <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold hover:bg-black transition shadow-xl">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-gray-500">
            Sudah punya akun? <a href="/user/login" class="text-blue-600 font-semibold hover:underline">Login</a>
        </p>
    </div>
</div>
@endsection