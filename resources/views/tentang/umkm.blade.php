@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <header class="relative py-28 px-4 text-center text-white bg-cover bg-center" 
            style="background-image: url('{{ asset('images/sasirangan-balangan.jpg') }}');">
        <div class="absolute inset-0 bg-emerald-900/80 shadow-inner"></div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-black mb-4 drop-shadow-xl">Tentang UMKM Balangan</h1>
            <p class="text-emerald-50 text-lg max-w-2xl mx-auto font-medium opacity-90">
                Mengenal lebih dekat dedikasi para pelaku usaha lokal di Kabupaten Balangan
            </p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-16 -mt-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            
            
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-emerald-100">
                    <p class="text-sm text-gray-600 leading-relaxed font-medium">
                        Sebuah potret dedikasi dari Kabupaten Balangan, di mana tradisi dan inovasi tumbuh beriringan. Kami percaya bahwa setiap karya yang lahir dari tangan masyarakat lokal membawa cerita tentang identitas, semangat juang, dan ketulusan untuk membangun ekonomi daerah yang lebih mandiri dan berkelanjutan
                    </p>
                </div>


                <div class="bg-emerald-600 p-8 rounded-[2rem] shadow-xl text-white">
                    <h3 class="font-bold text-xl mb-3">Bela & Beli Lokal</h3>
                    <p class="text-sm text-emerald-50 leading-relaxed">
                        Dengan berbelanja di katalog ini, Anda langsung berkontribusi memajukan ekonomi masyarakat Balangan
                    </p>
                </div>
            </div>

            
            <div class="md:col-span-2 bg-white p-8 md:p-12 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col h-full">
                <article class="prose prose-emerald max-w-none text-gray-600 flex-grow">
                    <h2 class="text-3xl font-black text-gray-800 mb-6">Visi & Tujuan</h2>
                    <p class="text-lg leading-relaxed mb-8">
                        <strong>Katalog Digital UMKM Balangan</strong> adalah wadah inovasi untuk memperkenalkan produk unggulan daerah ke pasar yang lebih luas. Kami percaya bahwa produk lokal Balangan memiliki kualitas yang mampu bersaing, baik dari segi rasa maupun keunikan budayanya
                    </p>

                    <h2 class="text-2xl font-black text-gray-800 mb-6">Kenapa Harus Produk Kami?</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 not-prose mb-12">
                        <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100">
                            <h4 class="font-bold text-emerald-800 mb-1 text-lg">Keaslian Terjamin</h4>
                            <p class="text-sm text-emerald-700 leading-relaxed">Dibuat langsung oleh tangan-tangan para pelaku usaha lokal Balangan</p>
                        </div>
                        <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100">
                            <h4 class="font-bold text-emerald-800 mb-1 text-lg">Resep Tradisional</h4>
                            <p class="text-sm text-emerald-700 leading-relaxed">Menjaga cita rasa turun-temurun yang autentik</p>
                        </div>
                    </div>

                
                    <div class="p-6 bg-gray-50 rounded-2xl italic border-l-4 border-emerald-600 text-gray-700 mb-12">
                        "Mendukung UMKM berarti merawat masa depan ekonomi daerah kita sendiri. Mari cintai produk lokal, mari bangga dengan karya Balangan"
                    </div>
                </article>

                
                <div class="mt-auto pt-6 border-t border-gray-50">
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke katalog
                    </a>
                </div>
            </div> 

        </div> 
    </main>
</div>
@endsection