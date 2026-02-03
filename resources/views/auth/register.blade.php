@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Registrasi</h2>
            <p class="mt-2 text-center text-sm text-gray-600">Buat akun pelanggan atau pengelola baru</p>
        </div>

        <form class="mt-8 space-y-6" action="{{ route('register.store') }}" method="POST" novalidate>
            @csrf
            <div class="rounded-md shadow-sm -space-y-px">
                <div class="mb-4">
                    <input name="nama" type="text" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Nama Lengkap"
                    autocomplete="name">
                </div>

                
                <div class="mb-4">
                    <input name="email" type="email"  required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Email"
                    autocomplete="off">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daftar Sebagai:</label>
                    <select name="role" id="roleSelect" onchange="toggleAdminCode()" class="block w-full px-3 py-3 border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="pelanggan" {{ old('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        <option value="pengelola" {{ old('role') == 'pengelola' ? 'selected' : '' }}>Pengelola</option>
                    </select>
                </div>

               
                <div id="adminCodeField" class="{{ old('role') == 'pengelola' ? '' : 'hidden' }} mb-4 p-4 bg-red-50 rounded-lg border border-red-100">
             <label class="block text-sm font-bold text-blue-600 mb-1">Kode Verifikasi Admin</label>
    
             <input name="admin_code" type="password" class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-red-200 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm" placeholder="Masukkan kode rahasia">
    
            <p class="mt-1 text-[10px] text-red-400 font-medium" style="font-style: italic !important; text-transform: lowercase !important;">
        *hanya untuk pengelola umkm balangan
    </p>

    @error('admin_code') <p class="text-blue-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
</div>

               
                <div class="mb-4">
                    <input name="password" type="password"
            required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Password Baru (Minimal 8 karakter)"
                    autocomplete="new-password">
                    @error('password') 
                        <p class="text-red-600 text-[10px] mt-1 font-bold italic lowercase">*{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            <div>
                
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 shadow-md">
                    Daftar Sekarang
                </button>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500 transition-colors">
                    Sudah punya akun? Masuk di sini
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleAdminCode() {
        const role = document.getElementById('roleSelect').value;
        const adminField = document.getElementById('adminCodeField');
        if (role === 'pengelola') {
            adminField.classList.remove('hidden');
        } else {
            adminField.classList.add('hidden');
        }
    }
</script>
@endsection