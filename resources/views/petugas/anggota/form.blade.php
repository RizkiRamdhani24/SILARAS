@extends('petugas.layout')

@section('title', $member ? 'Ubah Anggota' : 'Tambah Anggota')

@section('content')
    <section class="mx-auto max-w-3xl space-y-5 pt-6">
        <header>
            <a href="{{ route('petugas.anggota') }}" class="text-sm font-semibold text-blue-700 underline">Kembali ke Kelola Anggota</a>
            <h1 class="mt-3 text-2xl font-extrabold">{{ $member ? 'Ubah Data Anggota' : 'Tambah Anggota Baru' }}</h1>
        </header>

        @if (session('error'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Periksa kembali data yang diisi.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $member ? route('petugas.anggota.update', $member->id_anggota) : route('petugas.anggota.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
            @csrf
            @if ($member)
                @method('PUT')
            @endif

            <label class="block text-sm font-semibold">
                Nama lengkap
                <input name="nama_anggota" value="{{ old('nama_anggota', $member?->nama_anggota) }}" required maxlength="100" autocomplete="name" class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal">
                @error('nama_anggota') <span class="mt-1 block font-normal text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold">
                Email
                <input type="email" name="email_anggota" value="{{ old('email_anggota', $member?->email_anggota) }}" required maxlength="100" autocomplete="email" class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal">
                @error('email_anggota') <span class="mt-1 block font-normal text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold">
                Nomor telepon
                <input type="tel" name="no_telp" value="{{ old('no_telp', $member?->no_telp) }}" maxlength="20" autocomplete="tel" class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal">
                @error('no_telp') <span class="mt-1 block font-normal text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold">
                {{ $member ? 'Kata sandi baru (opsional)' : 'Kata sandi awal' }}
                <input type="password" name="password" {{ $member ? '' : 'required' }} minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal">
                @error('password') <span class="mt-1 block font-normal text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold">
                Konfirmasi kata sandi
                <input type="password" name="password_confirmation" {{ $member ? '' : 'required' }} minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal">
            </label>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-xl bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">{{ $member ? 'Simpan Perubahan' : 'Tambah Anggota' }}</button>
                <a href="{{ route('petugas.anggota') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </section>
@endsection
