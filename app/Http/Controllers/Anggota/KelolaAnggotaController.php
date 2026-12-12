<?php

namespace App\Http\Controllers\Anggota;

use App\Exceptions\LogAktivitasException;
use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Petugas;
use App\Services\DendaService;
use App\Services\LogAktivitasService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelolaAnggotaController extends Controller
{
    public function create(): View
    {
        return view('petugas.anggota.form', ['member' => null]);
    }

    public function kartu(Request $request): View
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:anggota,id_anggota'],
        ]);
        $members = Anggota::query()
            ->whereIn('id_anggota', $validated['ids'])
            ->orderBy('nama_anggota')
            ->get();
        $writer = new SvgWriter();
        $qrCodes = [];

        foreach ($members as $member) {
            $memberCode = 'AGT-' . str_pad((string) $member->id_anggota, 3, '0', STR_PAD_LEFT);
            $qrCodes[$member->id_anggota] = $writer->write(
                QrCode::create('SILARAS:' . $memberCode)
                    ->setSize(220)
                    ->setMargin(8),
                null,
                null,
                [SvgWriter::WRITER_OPTION_EXCLUDE_XML_DECLARATION => true]
            )->getString();
        }

        return view('petugas.anggota.kartu', compact('members', 'qrCodes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email_anggota' => mb_strtolower(trim((string) $request->input('email_anggota'))),
        ]);
        $data = $request->validate([
            'nama_anggota' => ['required', 'string', 'max:100'],
            'email_anggota' => ['required', 'email', 'max:100', 'unique:anggota,email_anggota'],
            'no_telp' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(?=(?:\\D*\\d){8,15}\\D*$)\\+?[0-9][0-9\\s().-]*$/',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (Petugas::query()->where('email_petugas', $data['email_anggota'])->exists()) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email_anggota' => 'Email sudah digunakan akun petugas.']);
        }

        try {
            $member = DB::transaction(function () use ($data) {
                $member = Anggota::create([
                    'nama_anggota' => $data['nama_anggota'],
                    'email_anggota' => $data['email_anggota'],
                    'no_telp' => $data['no_telp'] ?? null,
                    'password' => $data['password'],
                    'status_anggota' => Anggota::STATUS_AKTIF,
                ]);
                app(LogAktivitasService::class)->catat('tambah', 'anggota', $member->nama_anggota);

                return $member;
            }, 3);
        } catch (LogAktivitasException) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Anggota tidak tersimpan karena log aktivitas gagal disimpan. Coba lagi atau hubungi administrator.');
        }

        return redirect()->route('petugas.anggota')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function index(DendaService $dendaService)
    {
        $anggota = Anggota::query()
            ->orderBy('nama_anggota')
            ->get()
            ->map(function (Anggota $member) use ($dendaService) {
                $pinjamanAktif = $member->peminjaman()
                    ->whereIn('status_peminjaman', Peminjaman::STATUS_AKTIF)
                    ->count();
                $bebasTunggakan = $dendaService->bolehMeminjamBaru((int) $member->getKey());

                return [
                    'id_anggota' => $member->getKey(),
                    'id' => '#AGT-'.str_pad((string) $member->getKey(), 3, '0', STR_PAD_LEFT),
                    'induk' => 'ID: '.$member->getKey(),
                    'nama' => $member->nama_anggota,
                    'sub' => $member->email_anggota,
                    'email' => $member->email_anggota,
                    'telp' => $member->no_telp ?? '-',
                    'pinjam' => $pinjamanAktif,
                    'status' => $member->status_anggota === Anggota::STATUS_NONAKTIF ? 'Ditangguhkan' : 'Aktif',
                    'cat' => $member->status_anggota === Anggota::STATUS_NONAKTIF
                        ? 'ditangguhkan'
                        : ($bebasTunggakan ? 'bebas' : 'tunggakan'),
                    'catatan' => $bebasTunggakan ? 'bebas tunggakan' : 'ada tunggakan',
                    'tone' => $bebasTunggakan ? 'blue' : 'red',
                    'can_disable' => $member->status_anggota === Anggota::STATUS_AKTIF
                        && $pinjamanAktif === 0
                        && $bebasTunggakan,
                ];
            });

        return view('petugas.anggota.index', compact('anggota'));
    }

    public function edit(int $id): View
    {
        return view('petugas.anggota.form', [
            'member' => Anggota::query()->findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $member = Anggota::query()->findOrFail($id);
        $request->merge([
            'email_anggota' => mb_strtolower(trim((string) $request->input('email_anggota'))),
        ]);
        $data = $request->validate([
            'nama_anggota' => ['required', 'string', 'max:100'],
            'email_anggota' => [
                'required',
                'email',
                'max:100',
                Rule::unique('anggota', 'email_anggota')->ignore($member->id_anggota, 'id_anggota'),
            ],
            'no_telp' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(?=(?:\\D*\\d){8,15}\\D*$)\\+?[0-9][0-9\\s().-]*$/',
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (
            Petugas::query()
                ->where('email_petugas', $data['email_anggota'])
                ->exists()
        ) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email_anggota' => 'Email sudah digunakan akun petugas.']);
        }

        try {
            DB::transaction(function () use ($member, $data) {
                $member->fill([
                    'nama_anggota' => $data['nama_anggota'],
                    'email_anggota' => $data['email_anggota'],
                    'no_telp' => $data['no_telp'] ?? null,
                ]);
                if (! empty($data['password'])) {
                    $member->password = $data['password'];
                }
                $member->save();
                app(LogAktivitasService::class)->catat('ubah', 'anggota', $member->nama_anggota);
            }, 3);
        } catch (LogAktivitasException) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Perubahan tidak tersimpan karena log aktivitas gagal disimpan. Coba lagi atau hubungi administrator.');
        }

        return redirect()->route('petugas.anggota')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function aktifkan(int $id): RedirectResponse
    {
        try {
            DB::transaction(function () use ($id): void {
                $member = Anggota::query()->whereKey($id)->lockForUpdate()->firstOrFail();
                if ($member->status_anggota === Anggota::STATUS_AKTIF) {
                    return;
                }

                $member->update(['status_anggota' => Anggota::STATUS_AKTIF]);
                app(LogAktivitasService::class)->catat('ubah', 'anggota', 'aktifkan '.$member->nama_anggota);
            }, 3);
        } catch (LogAktivitasException) {
            return back()->with('error', 'Status tidak berubah karena log aktivitas gagal disimpan. Coba lagi atau hubungi administrator.');
        }

        return back()->with('success', 'Akun anggota berhasil diaktifkan kembali.');
    }

    public function nonaktifkan(int $id, DendaService $dendaService): RedirectResponse
    {
        try {
            $anggota = DB::transaction(function () use ($id, $dendaService) {
                $member = Anggota::query()->whereKey($id)->lockForUpdate()->firstOrFail();

                if ($member->status_anggota === Anggota::STATUS_NONAKTIF) {
                    return 'nonaktif';
                }

                $pinjamanAktif = $member->peminjaman()
                    ->whereIn('status_peminjaman', Peminjaman::STATUS_AKTIF)
                    ->exists();

                if ($pinjamanAktif) {
                    return 'pinjaman';
                }

                if (! $dendaService->bolehMeminjamBaru((int) $member->getKey())) {
                    return 'denda';
                }

                $member->update(['status_anggota' => Anggota::STATUS_NONAKTIF]);
                app(LogAktivitasService::class)->catat('hapus', 'anggota', 'nonaktif');

                return 'berhasil';
            }, 3);
        } catch (LogAktivitasException $exception) {
            return back()->with('error', 'Aksi dibatalkan karena log aktivitas gagal disimpan. Coba lagi atau hubungi administrator.');
        }

        if ($anggota === 'pinjaman') {
            return back()->with('error', 'Anggota masih memiliki peminjaman berjalan.');
        }

        if ($anggota === 'denda') {
            return back()->with('error', 'Anggota masih memiliki tagihan denda yang belum lunas.');
        }

        if ($anggota === 'nonaktif') {
            return back()->with('error', 'Akun anggota sudah nonaktif.');
        }

        return back()->with('success', 'Akun anggota berhasil dinonaktifkan.');
    }
}
