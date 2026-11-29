<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function create(Pengunjung $pengunjung)
    {
        $jadwal = Jadwal::orderByDesc('tgl_posyandu')->limit(10)->get();

        // Jadwal bawaan: yang paling dekat mulai hari ini, kalau tidak ada pakai yang terbaru
        $jadwalDefault = Jadwal::whereDate('tgl_posyandu', '>=', today())
            ->orderBy('tgl_posyandu')
            ->first() ?? $jadwal->first();

        return view('kunjungan.create', compact('pengunjung', 'jadwal', 'jadwalDefault'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'exists:pengunjung,nik'],
            'no_jadwal' => ['required', 'exists:jadwal,no_jadwal'],
            'berat_badan' => ['required', 'numeric', 'between:1,300'],
            'tinggi_badan' => ['required', 'numeric', 'between:30,250'],
            'tensi' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
        ]);

        $pengunjung = Pengunjung::findOrFail($data['nik']);

        // Tensi wajib untuk ibu hamil dan lansia, tidak untuk balita
        if ($pengunjung->kategori !== 'balita' && blank($data['tensi'] ?? null)) {
            return back()->withErrors(['tensi' => 'Tensi wajib diisi.'])->withInput();
        }

        // Satu pengunjung hanya satu kunjungan per jadwal
        $sudahAda = Kunjungan::where('nik', $data['nik'])
            ->where('no_jadwal', $data['no_jadwal'])
            ->exists();
        if ($sudahAda) {
            return back()->withErrors(['no_jadwal' => 'Pengunjung ini sudah tercatat di jadwal tersebut.'])->withInput();
        }

        $kader = $request->user()->petugas;
        abort_if($kader === null, 403, 'Akun ini belum terdaftar sebagai petugas.');

        Kunjungan::create([
            'nik' => $data['nik'],
            'kode_kader' => $kader->kode_petugas,
            'no_jadwal' => $data['no_jadwal'],
            'tanggal' => today(),
            'berat_badan' => $data['berat_badan'],
            'tinggi_badan' => $data['tinggi_badan'],
            'tensi' => $data['tensi'] ?? null,
            'status_tahap' => 'dasar',
        ]);

        return redirect()
            ->route('pengunjung.index', ['q' => $data['nik']])
            ->with('success', 'Pemeriksaan dasar tersimpan. Menunggu pemeriksaan lanjutan oleh petugas.');
    }
}
