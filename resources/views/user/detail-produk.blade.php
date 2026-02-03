@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-4">
        
        <div class="mb-6">
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 text-emerald-700 font-bold hover:text-emerald-500 transition group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Katalog</span>
            </a>
        </div>
        
      
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">
            
           
            <div class="w-full md:w-1/2 p-4 bg-gray-50">
                <div class="swiper mySwiper rounded-2xl shadow-md h-full bg-white">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-[500px] object-cover rounded-2xl">
                        </div>

                        @if($product->image2)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $product->image2) }}" class="w-full h-[500px] object-cover rounded-2xl">
                        </div>
                        @endif
                    </div>
                    
                    
                    <div class="swiper-button-next !text-white"></div>
                    <div class="swiper-button-prev !text-white"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            
            <div class="w-full md:w-1/2 p-8 md:p-12">
              
                

             <div class="mb-4">
    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold uppercase tracking-wider inline-block">
        {{ $product->category }}
    </span>
</div>

<h1 class="text-4xl font-black text-gray-900 mb-2">{{ $product->name }}</h1>
                
                <div class="flex items-center gap-1 mb-4">
    {{-- Menampilkan Bintang Kuning --}}
    <div class="flex text-amber-400 text-xl">
        @php 
            // Membulatkan rating ke angka terdekat (misal 4.2 jadi 4, 4.6 jadi 5)
            $rating = round($product->ratings_avg_rating ?? 0); 
        @endphp
        @for ($i = 1; $i <= 5; $i++)
            @if ($i <= $rating)
                ★
            @else
                <span class="text-gray-300">★</span>
            @endif
        @endfor
    </div>
    
    {{-- Angka Rating dan Jumlah Ulasan --}}
    <div class="flex items-center">
        <span class="text-sm font-bold text-gray-700 ml-2">
            {{ number_format($product->ratings_avg_rating ?? 0, 1) }}
        </span>
        <span class="text-sm text-gray-400 ml-2 font-medium italic">
            ({{ $product->ratings_count ?? 0 }} ulasan) — Balangan, Kalimantan Selatan
        </span>
    </div>
</div>

                <div class="mb-8">
                    <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-[0.2em] mb-3">Deskripsi Produk</h2>
                    <div class="h-1 w-12 bg-emerald-500 mb-4 rounded-full"></div>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line text-lg">
                        {{ $product->description ?? 'Tidak ada deskripsi lengkap untuk produk ini.' }}
                    </p>
                </div>

                <div class="border-t border-gray-100 pt-6">
    <p class="text-sm text-gray-400 font-bold uppercase mb-1">Harga</p>
    <p class="text-4xl font-black text-gray-900 mb-8">
        Rp {{ number_format($product->price, 0, ',', '.') }}
    </p>
    
    
    <a href="https://wa.me/6289988776655?text=Halo%20Admin,%20saya%20tertarik%20memesan%20{{ urlencode($product->name) }}" 
       class="flex items-center justify-center gap-3 w-full py-5 bg-[#25D366] text-white rounded-2xl font-bold text-xl hover:bg-[#128C7E] transition-all shadow-xl shadow-green-200 border-b-4 border-green-700 active:border-b-0 active:translate-y-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.879 1.02 3.981 1.56 6.125 1.561h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        Order via WhatsApp
    </a>
</div>
            </div>
        </div>
    </div>
</div>


<script>
  var swiper = new Swiper(".mySwiper", {
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    loop: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
  });
</script>

<style>
    .swiper-pagination-bullet-active {
        background-color: #10b981 !important;
    }
</style>
@endsection