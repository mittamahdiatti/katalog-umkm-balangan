@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-blue-50 px-4">
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-blue-600">Selamat Datang!</h2>
            <p class="text-gray-400 mt-2">Silahkan masuk untuk melihat katalog terbaru</p>
        </div>

        <form action="#" method="GET" class="space-y-6">
            <div>
                <input type="email" class="w-full px-5 py-4 bg-gray-100 border-none rounded-2xl focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Email Anda">
            </div>
            <div>
                <input type="password" class="w-full px-5 py-4 bg-gray-100 border-none rounded-2xl focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Password">
            </div>
            
            <button type="submit" class="w-full bg-blue-500 text-white py-4 rounded-2xl font-bold shadow-lg hover:bg-blue-600 hover:shadow-blue-200 transition-all duration-300 transform hover:-translate-y-1">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-gray-500">Belum punya akun? 
                <a href="/user/register" class="text-blue-500 font-bold hover:underline">Daftar Disini</a>
            </p>
        </div>
    </div>
</div>
@endsection