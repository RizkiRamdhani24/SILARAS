@extends('petugas.layout')

@section('title', 'Kartu Anggota')

@section('content')
    <section class="mx-auto max-w-5xl space-y-5 py-6">
        <header class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <div>
                <h1 class="text-2xl font-extrabold">Kartu Anggota</h1>
                <p class="mt-1 text-sm text-slate-600">Pindai QR untuk membaca kode anggota SILARAS.</p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="window.print()" class="rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Cetak Kartu</button>
                <a href="{{ route('petugas.anggota') }}" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Kembali</a>
            </div>
        </header>

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($members as $member)
                <article class="flex min-h-56 items-center gap-5 rounded-2xl border-2 border-blue-800 bg-white p-5 shadow-sm print:break-inside-avoid print:shadow-none">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">SILARAS · KARTU ANGGOTA</p>
                        <h2 class="mt-4 break-words text-xl font-extrabold">{{ $member->nama_anggota }}</h2>
                        <p class="mt-2 font-mono text-sm font-semibold text-slate-700">AGT-{{ str_pad((string) $member->id_anggota, 3, '0', STR_PAD_LEFT) }}</p>
                        <p class="mt-1 break-all text-xs text-slate-600">{{ $member->email_anggota }}</p>
                        <p class="mt-4 text-xs font-semibold uppercase text-emerald-700">{{ ucfirst($member->status_anggota) }}</p>
                    </div>
                    <div class="w-36 shrink-0 [&_svg]:h-auto [&_svg]:w-full">
                        {!! $qrCodes[$member->id_anggota] !!}
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <style>
        @media print {
            @page { margin: 12mm; }
            body { background: white !important; }
            .petugas-sidebar, header.sticky, footer, #toast { display: none !important; }
            main { padding: 0 !important; }
            .min-h-screen { min-height: 0 !important; }
        }
    </style>
@endsection
