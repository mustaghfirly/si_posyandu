<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Laporan;
use Illuminate\Http\Request;

class PuskesmasController extends Controller
{
    // Laporan yang sudah dikirim kader (draft tidak terlihat oleh Puskesmas)
    public function laporanIndex()
    {
        $laporan = Laporan::whereIn('status_kirim', ['terkirim', 'diterima'])
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->get();

        return view('puskesmas.laporan.index', compact('laporan'));
    }

    public function laporanShow(Laporan $laporan)
    {
        abort_if($laporan->status_kirim === 'draft', 404);

        return view('puskesmas.laporan.show', [
            'laporan' => $laporan,
            'rekap' => $laporan->rekap(),
        ]);
    }

    public function terima(Laporan $laporan)
    {
        if ($laporan->status_kirim !== 'terkirim') {
            return back()->withErrors(['terima' => 'Laporan ini tidak bisa ditandai diterima.']);
        }

        $laporan->update(['status_kirim' => 'diterima']);

        return redirect()
            ->route('puskesmas.laporan.show', $laporan)
            ->with('success', 'Laporan ' . $laporan->periode . ' ditandai diterima.');
    }

    public function jadwalIndex()
    {
        $jadwal = Jadwal::orderByDesc('tgl_posyandu')->limit(20)->get();

        return view('puskesmas.jadwal', compact('jadwal'));
    }

    public function jadwalStore(Request $request)
    {
        $data = $request->validate([
            'tgl_posyandu' => ['required', 'date', 'after_or_equal:today'],
            'sasaran_posyandu' => ['required', 'array', 'min:1'],
            'sasaran_posyandu.*' => ['in:balita,ibu_hamil,lansia'],
        ]);

        if (Jadwal::whereDate('tgl_posyandu', $data['tgl_posyandu'])->exists()) {
            return back()
                ->withErrors(['tgl_posyandu' => 'Sudah ada jadwal pada tanggal itu.'])
                ->withInput();
        }

        Jadwal::create($data);

        return redirect()
            ->route('puskesmas.jadwal.index')
            ->with('success', 'Jadwal berhasil dikirim ke posyandu.');
    }
}
