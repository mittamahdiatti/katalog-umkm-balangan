@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        
        
        @if(session('success'))
            <div class="mb-6 animate-fade-in-down">
                <div class="bg-white text-emerald-600 px-6 py-4 rounded-2xl shadow-lg flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-indigo-100/50 border border-white overflow-hidden">
            
           
            <div class="relative h-48 bg-pink-500">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20"></div>
                <div class="absolute -bottom-16 left-10">
                    <div class="w-32 h-32 bg-white rounded-3xl shadow-xl flex items-center justify-center p-2">
                        <div class="w-full h-full bg-gradient-to-tr bg-pink-400 rounded-2xl flex items-center justify-center text-4xl font-black text-white shadow-inner">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-20 px-10 pb-10">
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <h1 class="text-4xl font-black text-gray-900 tracking-tight">{{ $user->name }}</h1>
                        <p class="text-indigo-500 font-semibold flex items-center gap-2 mt-1">
                            
                        </p>
                    </div>
                    
                </div>

                <form action="{{ route('user.profile.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @csrf
                    @method('PUT')

                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" 
                            class="w-full px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-50/50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none text-gray-700 font-medium">
                    </div>

                
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Alamat Email</label>
                        <input type="email" value="{{ $user->email }}" readonly 
                            class="w-full px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-100 text-gray-400 cursor-not-allowed outline-none font-medium">
                    </div>

                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Tanggal Bergabung</label>
                        <div class="w-full px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-100 text-gray-400 flex items-center gap-2 font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $user->created_at->format('d F Y') }}
                        </div>
                    </div>

                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Status Akun</label>
                        <div class="w-full px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-100 text-gray-400 flex items-center gap-2 font-medium capitalize">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                         {{ $user->role }}
                        </div>
                    </div>

                    
                    <div class="md:col-span-2 pt-6 border-t border-gray-100 mt-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="max-w-xs">
                                <label class="block text-sm font-bold text-gray-700">Ganti Password</label>
                                <p class="text-xs text-gray-400 mt-1 italic">* Kosongkan jika tidak ingin mengganti</p>
                            </div>
                            <input type="password" name="password" placeholder="••••••••" 
                                class="flex-1 px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-50/50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                        </div>
                    </div>

                    
                    <div class="md:col-span-2 flex flex-col sm:flex-row gap-4 pt-8">
                        <button type="submit" 
                            class="flex-1 px-8 py-4 bg-emerald-700 hover:bg-emerald-500 text-white font-bold rounded-2xl shadow-xl shadow-emerald-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('user.dashboard') }}" 
                            class="px-8 py-4 bg-emerald-700 border-2 text-white font-bold rounded-2xl hover:bg-emerald-500 transition-all text-center">
                            Kembali ke Katalog
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down { animation: fade-in-down 0.5s ease-out; }
</style>
@endsection