@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-lg border-t-4 border-indigo-600">
        <h2 class="text-2xl font-bold text-center text-gray-800">Login Admin UMKM</h2>
        <p class="text-sm text-center text-gray-500 mb-6">Kelola katalog produk Anda</p>

        <form action="#" method="GET" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email Admin</label>
                <input type="email" class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="admin@umkm.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 transition">
                Masuk ke Panel Admin
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="/admin/register" class="text-sm text-indigo-600 hover:underline">Belum punya akun admin? Daftar</a>
        </div>
    </div>
</div>
@endsection