@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    @include('layouts.sidebar')

    <main class="flex-1 p-10 overflow-y-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Katalog Produk UMKM Balangan</h1>
            <p class="text-gray-500 mt-1">Kelola daftar produk Anda di sini</p>
        </div>

        
        @if(session('success'))
        <div id="alert-success" class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold rounded-r-lg shadow-sm transition-opacity duration-500">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const alert = document.getElementById('alert-success');
                if(alert) alert.style.opacity = '0';
                setTimeout(() => alert ? alert.remove() : null, 500);
            }, 3000);
        </script>
        @endif

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 uppercase font-bold tracking-wider">Total Barang</p>
                <h3 class="text-3xl font-bold mt-1 text-indigo-600">{{ $products->count() }}</h3>
            </div>
        </div>

        
        <div class="mb-6 flex flex-wrap items-center gap-3">
            
            <a href="{{ route('products.create') }}" 
               class="flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all transform active:scale-95 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Produk
            </a>

            <form action="{{ route('admin.dashboard') }}" method="GET" class="relative flex-1 max-w-sm">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." 
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none shadow-sm transition text-sm text-gray-700">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>

            @if(request('search'))
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-5 py-2.5 bg-gray-200 text-gray-700 text-sm font-bold rounded-xl hover:bg-gray-300 transition shadow-sm">
                    Reset
                </a>
            @endif
        </div>

        
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-800">Daftar Produk</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Foto</th>
                            <th class="px-6 py-4">Nama Produk</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 object-cover rounded-2xl shadow-sm">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-2xl flex items-center justify-center text-gray-400 text-xs text-center">No Image</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $product->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold uppercase">{{ $product->category }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="openEditModal({{ json_encode($product) }})" 
                                            class="text-indigo-600 hover:text-indigo-800 font-bold bg-indigo-50 px-4 py-2 rounded-xl transition text-sm">
                                        Edit
                                    </button>

                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold bg-red-50 px-4 py-2 rounded-xl transition text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($products->isEmpty())
                    <div class="p-10 text-center text-gray-400">Belum ada produk yang ditemukan.</div>
                @endif
            </div>
        </div>
    </main>
</div>


<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto flex items-center justify-center">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-2xl p-8 mx-4 my-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Edit Informasi Produk</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="name" id="edit_name" required class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" id="edit_harga" required class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="4" class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Utama</label>
                    <div class="flex flex-col gap-3">
                        <img id="edit_preview_1" src="" class="w-24 h-24 object-cover rounded-lg border shadow-sm hidden">
                        <label class="cursor-pointer bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-100 text-center transition border border-indigo-200">
                            Ganti Foto
                            <input type="file" name="image1" class="hidden" onchange="updateFileName(this, 'label1', 'edit_preview_1')">
                        </label>
                        <span id="label1" class="text-[10px] text-gray-400 truncate"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Tambahan</label>
                    <div class="flex flex-col gap-3">
                        <img id="edit_preview_2" src="" class="w-24 h-24 object-cover rounded-lg border shadow-sm hidden">
                        <label class="cursor-pointer bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-100 text-center transition border border-indigo-200">
                            Ganti Foto
                            <input type="file" name="image2" class="hidden" onchange="updateFileName(this, 'label2', 'edit_preview_2')">
                        </label>
                        <span id="label2" class="text-[10px] text-gray-400 truncate"></span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg font-bold hover:bg-gray-200 transition">Batal</button>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 shadow-md transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>


<script>
function openEditModal(product) {
    const modal = document.getElementById('editModal');
    
    
    document.getElementById('edit_name').value = product.name || '';
    document.getElementById('edit_harga').value = product.price || 0; 
    document.getElementById('edit_deskripsi').value = product.description || '';
    
    
    const p1 = document.getElementById('edit_preview_1');
    if (product.image) {
        p1.src = '/storage/' + product.image;
        p1.classList.remove('hidden');
    } else {
        p1.classList.add('hidden');
    }

  
    const p2 = document.getElementById('edit_preview_2');
    if (product.image2) {
        p2.src = '/storage/' + product.image2;
        p2.classList.remove('hidden');
    } else {
        p2.classList.add('hidden');
    }
    
    
    document.getElementById('editForm').action = "/admin/products/" + product.id;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function updateFileName(input, labelId, previewId) {
    const fileName = input.files[0] ? input.files[0].name : "Belum ada file dipilih";
    document.getElementById(labelId).innerText = fileName;
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const preview = document.getElementById(previewId);
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection