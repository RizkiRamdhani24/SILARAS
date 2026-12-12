<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        $query = LogAktivitas::query()
            ->orderByDesc('waktu')
            ->orderByDesc('id');

        if (! empty($validated['dari'])) {
            $mulai = Carbon::createFromFormat('!Y-m-d', $validated['dari'], 'Asia/Jakarta')
                ->utc();
            $query->where('waktu', '>=', $mulai);
        }

        if (! empty($validated['sampai'])) {
            $akhir = Carbon::createFromFormat('!Y-m-d', $validated['sampai'], 'Asia/Jakarta')
                ->addDay()
                ->utc();
            $query->where('waktu', '<', $akhir);
        }

        return view('petugas.log-aktivitas.index', [
            'logs' => $query->get(),
            'dari' => $validated['dari'] ?? '',
            'sampai' => $validated['sampai'] ?? '',
        ]);
    }
}
