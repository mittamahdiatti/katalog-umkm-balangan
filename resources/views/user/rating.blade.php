@extends('layouts.app')

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="min-h-screen bg-gray-50 text-gray-800" x-data="{ open: false, productName: '', productId: null, rating: 0 }">
   
<header class="relative py-20 px-4 text-center text-white bg-cover bg-center overflow-hidden" 
        style="background-image: url('{{ asset('images/sasirangan-balangan.jpg') }}');">
    <div class="absolute inset-0 bg-black/40 shadow-inner"></div>

    <div class="relative z-10">
        <h1 class="text-3xl md:text-4xl font-extrabold mb-2 drop-shadow-lg">
            Penilaian Produk
        </h1>
        <p class="text-emerald-50 font-medium drop-shadow">
            Berikan Penilaian Anda untuk Produk UMKM Balangan
        </p>
    </div>
</header>

   <div class="max-w-7xl mx-auto px-4 pt-8">
    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 text-emerald-700 font-bold hover:text-emerald-500 transition group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg> Kembali ke Katalog
    </a>

    <div class="mt-6">
        <div class="relative max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" id="searchInput" 
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-2xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition" 
                placeholder="Cari produk UMKM">
        </div>
    </div>
</div>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-5 flex flex-col">
                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-40 object-cover rounded-2xl mb-4">
                <h3 class="font-bold text-gray-900 mb-4 flex-1">{{ $product->name }}</h3>

                <div class="mt-auto">
                    @if(isset($userRatings[$product->id]))
                      
                        <button @click="open = true; productId = {{ $product->id }}; productName = '{{ $product->name }}'; rating = {{ $userRatings[$product->id] }}" 
                                class="w-full py-2 bg-emerald-100 text-emerald-700 rounded-xl font-bold text-sm border border-emerald-100 hover:bg-emerald-100 transition flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Penilaian (★ {{ $userRatings[$product->id] }})
                        </button>
                    @else
                   
                        <button @click="open = true; productId = {{ $product->id }}; productName = '{{ $product->name }}'; rating = 0" 
                                class="w-full py-2 bg-emerald-100 text-emerald-700 rounded-xl font-bold text-sm border border-emerald-100 hover:bg-emerald-100 transition flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Beri Penilaian
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </main>

    
    <div 
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
    >
        <div @click.away="open = false" class="bg-white rounded-3xl max-w-sm w-full p-8 shadow-2xl transition-all border border-white/20">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">⭐</div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Berikan Rating</h3>
                <p x-text="productName" class="text-sm text-gray-500 mb-6 font-medium"></p>
            </div>
            
            <div class="flex justify-center gap-2 mb-8">
                <template x-for="i in 5">
                    <button @click="rating = i" class="text-4xl transition transform hover:scale-125 focus:outline-none"
                        :class="i <= rating ? 'text-amber-400' : 'text-gray-200'">★</button>
                </template>
            </div>

            <div class="flex gap-3">
                <button type="button" @click="open = false" class="flex-1 py-3 text-gray-400 font-bold hover:text-gray-600 transition">
                    Batal
                </button>

                <button type="button" @click="
                    if(rating === 0) { alert('Silakan pilih bintang terlebih dahulu!'); return; }
                    
                    fetch('{{ route('user.rating.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            rating: rating
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            alert('Terima kasih! Rating berhasil disimpan.');
                            window.location.reload(); // Reload agar tombol berubah status
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menyimpan rating.');
                    })" 
                    class="flex-1 py-3 bg-emerald-600 text-white font-bold rounded-2xl hover:bg-emerald-700 shadow-lg transition">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        
        
        let cards = document.querySelectorAll('main .grid > div');

        cards.forEach(card => {
            let name = card.querySelector('h3').innerText.toLowerCase();
            
            if (name.includes(filter)) {
                card.style.setProperty('display', 'flex', 'important'); 
            } else {
                card.style.setProperty('display', 'none', 'important'); 
            }
        });
    });
</script>

@endsection