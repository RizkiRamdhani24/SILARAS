<header class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-100 bg-white/90 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">
    <button type="button" data-sidebar-toggle
            class="grid size-10 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden"
            aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
        @include('petugas.partials.icon', ['name' => 'menu'])
    </button>

    <p class="flex items-center gap-2 text-sm font-medium">
        @include('petugas.partials.icon', ['name' => 'calendar', 'class' => 'size-5 text-blue-700'])
        <span>{{ now()->format('l, j F Y') }}</span>
    </p>

    <div class="ml-auto flex shrink-0 items-center justify-end gap-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">
                <span class="size-2 rounded-full bg-red-600"></span>Logout
            </button>
        </form>

        <a href="{{ route('petugas.notifikasi.index') }}" class="relative grid size-10 place-items-center rounded-xl text-slate-600 hover:bg-slate-100" aria-label="Notifikasi petugas">
            @include('petugas.partials.icon', ['name' => 'bell'])
            @if (($jumlahNotifikasiPetugasBelumDibaca ?? 0) > 0)
                <span class="absolute -right-1 -top-1 min-w-5 rounded-full bg-red-600 px-1 text-center text-[10px] font-bold leading-5 text-white">{{ $jumlahNotifikasiPetugasBelumDibaca > 99 ? '99+' : $jumlahNotifikasiPetugasBelumDibaca }}</span>
            @endif
        </a>

        <a href="{{ route('petugas.profile') }}"
           class="grid size-10 place-items-center rounded-full bg-blue-700 text-sm font-bold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700"
           title="Buka profil {{ $namaPetugas }}" aria-label="Buka profil {{ $namaPetugas }}">{{ $inisial }}</a>
    </div>
</header>
