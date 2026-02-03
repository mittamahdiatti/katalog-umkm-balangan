@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    @include('layouts.sidebar')

    <main class="flex-1 p-10 overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Pengaturan Profil</h1>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 max-w-2xl overflow-hidden">
            <div class="p-8 bg-pink-500 text-white flex items-center gap-6">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-3xl font-bold border-4 border-white/30">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
    <h2 class="text-2xl font-bold uppercase tracking-wide"> {{ $user->name }} </h2>
    <p class="text-indigo-100 opacity-90 font-medium">
        @if($user->role === 'superadmin')
            Admin Utama UMKM Balangan
        @else
            Admin UMKM Balangan
        @endif
    </p>
</div>
            </div>

            @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
@endif

            <form action="{{ route('admin.profile.update') }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pengelola</label>
                    <input type="text" name="name" value="{{ $user->name }}" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <input type="email" value="{{ $user->email }}" readonly 
                        class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 text-gray-500 cursor-not-allowed outline-none">
                </div>

   @if($user->role === 'superadmin' || $user->role === 'pengelola')
    <div class="space-y-2">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor WhatsApp</label>
        <input type="text" 
               name="whatsapp" 
               @if($user->role === 'superadmin')
                    value="081267543024" 
               @else
                    value="089578025643" 
               @endif
               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none">
    </div>
@endif
   

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Bergabung</label>
                    <input type="text" value="{{ $user->created_at->format('d F Y') }}" readonly 
                        class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 text-gray-500 cursor-not-allowed outline-none">
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-4">* Kosongkan password jika tidak ingin menggantinya</p>
                    
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none">
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" 
                        class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 transition-all transform active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection