@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🛍️</span>
                    <span class="text-xl font-bold text-gray-800">Katalog<span class="text-emerald-600">UMKMBalangan</span></span>
                </div>

                <div class="flex items-center gap-4 relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-2xl text-gray-600 hover:text-gray-900 focus:outline-none">⋮</button>
                
                    <div x-show="open" @click.away="open = false" class="absolute right-0 top-10 w-48 bg-white rounded-lg shadow-xl border border-gray-100 py-2 z-50" style="display: none;">
                        <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-600">Profil Saya</a>
                        <a href="{{ route('tentang.umkm') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-600">Tentang UMKM</a>
                        <a href="{{ route('user.product.rating') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-600">Beri Penilaian</a>
                        <hr class="my-1 border-gray-100">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Keluar</button>
                        </form>
                    </div>
                </div> 
            </div>
        </div>
    </nav>

    
    <header class="relative py-20 px-4 text-center text-white bg-cover bg-center overflow-hidden" 
            style="background-image: url('{{ asset('images/sasirangan-balangan.jpg') }}');">
        <div class="absolute inset-0 bg-black/50 shadow-inner"></div>

        <div class="relative z-10">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-2 drop-shadow-lg">
                Jelajahi Cita Rasa Autentik Bumi Sanggam
            </h1>
            <p class="text-emerald-50 font-medium drop-shadow">
                Dari dapur UMKM lokal langsung ke hadapan Anda. Nikmati kelezatan kudapan khas Balangan
            </p>
            <p class="text-emerald-50 font-medium drop-shadow">
                yang diolah dengan bahan pilihan berkualitas
            </p>
        </div>
    </header>

    
    <div class="max-w-7xl mx-auto px-4 mt-8">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="dashboardSearch" 
                       placeholder="Cari produk UMKM" 
                       class="w-full pl-12 pr-10 py-3 bg-white border border-gray-200 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            <div class="relative w-full md:w-auto">
                <button id="filterBtn" class="w-full md:w-auto flex items-center justify-center gap-2 px-6 py-3 bg-white border border-gray-200 rounded-xl shadow-sm font-bold text-gray-700 hover:bg-gray-50 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>{{ request('category') ?? 'Kategori' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="filterMenu" class="hidden absolute right-0 mt-2 w-full md:w-56 bg-white border border-gray-100 rounded-xl shadow-xl z-50 overflow-hidden">
                    <div class="py-1">
                        <a href="{{ route('user.dashboard') }}" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700"> Semua Produk </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('user.dashboard', ['category' => $cat]) }}" 
                               class="block px-4 py-3 text-sm font-medium {{ request('category') == $cat ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6" id="productGrid">
            @foreach ($products as $product)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-lg transition flex flex-col h-full">
                <a href="{{ route('user.product.show', $product->id) }}" class="block relative h-44 overflow-hidden bg-gray-100">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                    <div class="absolute top-2 left-2">
                        <span class="bg-white/90 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded shadow-sm">{{ $product->category }}</span>
                    </div>
                </a>

                <div class="p-4 flex flex-col flex-1">
                    <a href="{{ route('user.product.show', $product->id) }}" class="block hover:text-emerald-600 transition">
                        <h3 class="product-name text-sm font-bold text-gray-800 line-clamp-2 h-10 mb-1">{{ $product->name }}</h3>
                    </a>

                    <div class="flex items-center gap-1 mb-3">
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-sm font-bold text-gray-700">{{ number_format($product->ratings_avg_rating ?? 0, 1) }}</span>
                        <span class="text-gray-300">|</span>
                        <span class="text-[10px] text-gray-500">{{ $product->ratings_count ?? 0 }} ulasan</span>
                    </div>

                    <p class="text-lg font-black text-gray-900 mb-4 mt-auto">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <a href="https://wa.me/6289988776655?text=Halo%20Admin,%20saya%20tertarik%20memesan%20{{ urlencode($product->name) }}" 
                       target="_blank"
                       class="flex items-center justify-center gap-1.5 w-full py-1.5 bg-[#25D366] text-white rounded-lg text-[10px] md:text-xs font-bold hover:bg-[#128C7E] transition-all shadow-md border-b-2 border-green-700 active:border-b-0 active:translate-y-0.5">
                        Order via WhatsApp
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </main>
</div>


<script> 
    document.getElementById('dashboardSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let productCards = document.querySelectorAll('#productGrid > div');
        productCards.forEach(card => {
            let nameTag = card.querySelector('.product-name');
            if (nameTag) {
                let name = nameTag.innerText.toLowerCase();
                card.style.display = name.includes(filter) ? "" : "none";
            }
        });
    });


    const filterBtn = document.getElementById('filterBtn');
    const filterMenu = document.getElementById('filterMenu');
    filterBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        filterMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', () => filterMenu.classList.add('hidden'));
</script>
@endsection