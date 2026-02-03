@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    @include('layouts.sidebar')

    <main class="flex-1 p-10 overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Manajemen Admin</h1>
        <p class="text-gray-600 mb-8">Daftar akun pengelola yang terdaftar di sistem UMKM Balangan</p>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-black font-black uppercase text-xs">Nama Pengelola</th>
                            <th class="px-6 py-4 text-black font-black uppercase text-xs">Email</th>
                            <th class="px-6 py-4 text-black font-black uppercase text-xs">Tanggal Bergabung</th>
                            <th class="px-6 py-4 text-black font-black uppercase text-xs">Status</th>
                            <th class="px-6 py-4 text-black font-black uppercase text-xs text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-black font-bold">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-black">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-black">{{ $user->created_at->format('d F Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-black uppercase">
                                    Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                    @csrf
                                    @method('DELETE') 
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-black text-sm uppercase">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        @if(session('success'))
            <div class="mt-4 p-4 bg-green-100 text-green-700 rounded-xl font-bold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mt-4 p-4 bg-red-100 text-red-700 rounded-xl font-bold">
                {{ session('error') }}
            </div>
        @endif
    </main>
</div>
@endsection