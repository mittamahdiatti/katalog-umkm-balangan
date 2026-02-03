<aside class="w-64 bg-indigo-600 h-screen flex flex-col text-white shadow-xl">
    
    <div class="p-8 flex justify-center">
        <h2 class="uppercase tracking-tighter text-center" style="font-family: 'Montserrat', sans-serif; font-weight: 900;">
            @if(Auth::user()->role === 'superadmin')
                <div class="flex flex-col items-center">
                    <span class="text-white text-2xl leading-none">SUPER</span>
                    <span class="text-indigo-200 text-2xl leading-none">ADMIN</span>
                </div>
            @else
                <div class="flex flex-col items-center">
                    <span class="text-white text-lg leading-tight">ADMIN UMKM</span>
                    <span class="text-indigo-200 text-xl leading-tight">BALANGAN</span>
                </div>
            @endif
        </h2>
    </div>

    <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
        
        
        @if(Auth::user()->role === 'superadmin')
            
            <a href="{{ route('admin.list') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.list') ? 'bg-white/20 shadow-md' : 'hover:bg-white/10' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="font-bold text-sm text-white">Daftar Admin</span>
            </a>

            <a href="{{ route('admin.user.list') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.user.list') ? 'bg-white/20 shadow-md' : 'hover:bg-white/10' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="font-bold text-sm text-white">Daftar User</span>
            </a>
        @endif

        
        @if(Auth::user()->role === 'pengelola')
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 shadow-md' : 'hover:bg-white/10' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                <span class="font-bold text-sm text-white">Dashboard</span>
            </a>
        @endif



        
        <a href="{{ route('admin.profile') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.profile') ? 'bg-white/20 shadow-md' : 'hover:bg-white/10' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="font-bold text-sm text-white">Profil</span>
        </a>
    </nav>

    
    <div class="p-4 border-t border-white/10">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-white hover:bg-indigo-400/20 rounded-xl font-bold transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
    </div>
</aside>