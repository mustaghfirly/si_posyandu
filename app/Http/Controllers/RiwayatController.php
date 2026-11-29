<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));

        $kategori = $request->query('kategori');
        if (! in_array($kategori, ['balita', 'ibu_hamil', 'lansia'], true)) {
            $kategori = null;
        }

        $kunjungan = Kunjungan::with(['pengunjung', 'jadwal', 'balita', 'bumil', 'lansia'])
            ->when($kategori, fn($query) => $query->whereHas(
                'pengunjung',
                fn($p) => $p->where('kategori', $kategori)
            ))
            ->when($cari !== '', fn($query) => $query->whereHas(
                'pengunjung',
                fn($p) => $p->where(function ($w) use ($cari) {
                    $w->where('nik', $cari)->orWhere('nama', 'like', "%{$cari}%");
                })
            ))
            ->orderByDesc('tanggal')
            ->orderByDesc('no_kunjungan')
            ->paginate(15)
            ->withQueryString();

        return view('riwayat.index', [
            'kunjungan' => $kunjungan,
            'cari' => $cari,
            'kategori' => $kategori,
            'batasGula' => PemeriksaanController::BATAS_GULA_DARAH,
        ]);
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pengunjung', 'jadwal', 'kader', 'petugas', 'balita', 'bumil', 'lansia']);

        $imt = null;
        if ((float) $kunjungan->tinggi_badan > 0) {
            $meter = (float) $kunjungan->tinggi_badan / 100;
            $imt = round((float) $kunjungan->berat_badan / ($meter * $meter), 1);
        }

        return view('riwayat.show', [
            'kunjungan' => $kunjungan,
            'imt' => $imt,
            'tensiTinggi' => PemeriksaanController::tensiTinggi($kunjungan->tensi),
            'batasGula' => PemeriksaanController::BATAS_GULA_DARAH,
        ]);
    }
}
