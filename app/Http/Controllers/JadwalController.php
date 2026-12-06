<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::withCount('kunjungan')
            ->orderByDesc('tgl_posyandu')
            ->get();

        return view('jadwal.index', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if (Jadwal::whereDate('tgl_posyandu', $data['tgl_posyandu'])->exists()) {
            return back()
                ->withErrors(['tgl_posyandu' => 'Sudah ada jadwal pada tanggal itu.'])
                ->withInput();
        }

        Jadwal::create($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil disimpan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $jadwal->loadCount('kunjungan');

        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $this->validasi($request);

        $bentrok = Jadwal::whereDate('tgl_posyandu', $data['tgl_posyandu'])
            ->where('no_jadwal', '<>', $jadwal->no_jadwal)
            ->exists();

        if ($bentrok) {
            return back()
                ->withErrors(['tgl_posyandu' => 'Sudah ada jadwal lain pada tanggal itu.'])
                ->withInput();
        }

        $jadwal->update($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal ' . $jadwal->kode . ' berhasil diubah.');
    }

    public function destroy(Jadwal $jadwal)
    {
        if ($jadwal->kunjungan()->exists()) {
            return back()->withErrors([
                'hapus' => 'Jadwal ' . $jadwal->kode . ' sudah dipakai oleh kunjungan, jadi tidak bisa dihapus.',
            ]);
        }

        $kode = $jadwal->kode;
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal ' . $kode . ' berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tgl_posyandu' => ['required', 'date'],
            'sasaran_posyandu' => ['required', 'array', 'min:1'],
            'sasaran_posyandu.*' => ['in:balita,ibu_hamil,lansia'],
        ]);
    }
}
