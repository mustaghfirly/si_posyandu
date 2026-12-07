<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        /** @var \App\Models\User $user */
        $user = $request->user();
        $kader = $user->petugas;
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

    public function edit(Kunjungan $kunjungan)
    {
        if ($tolak = $this->tolakJikaTerkunci($kunjungan)) {
            return $tolak;
        }

        $kunjungan->load(['pengunjung', 'jadwal']);

        $jadwal = Jadwal::orderByDesc('tgl_posyandu')->limit(20)->get();
        if (! $jadwal->contains('no_jadwal', $kunjungan->no_jadwal)) {
            $jadwal->push($kunjungan->jadwal);
        }

        return view('kunjungan.edit', compact('kunjungan', 'jadwal'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        if ($tolak = $this->tolakJikaTerkunci($kunjungan)) {
            return $tolak;
        }

        $pengunjung = $kunjungan->pengunjung;

        $data = $request->validate([
            'no_jadwal' => ['required', 'exists:jadwal,no_jadwal'],
            'berat_badan' => ['required', 'numeric', 'between:1,300'],
            'tinggi_badan' => ['required', 'numeric', 'between:30,250'],
            'tensi' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
        ]);

        if ($pengunjung->kategori !== 'balita' && blank($data['tensi'] ?? null)) {
            return back()->withErrors(['tensi' => 'Tensi wajib diisi.'])->withInput();
        }

        if ($pengunjung->kategori === 'balita') {
            $data['tensi'] = null;
        }

        $kembar = Kunjungan::where('nik', $kunjungan->nik)
            ->where('no_jadwal', $data['no_jadwal'])
            ->where('no_kunjungan', '<>', $kunjungan->no_kunjungan)
            ->exists();
        if ($kembar) {
            return back()->withErrors(['no_jadwal' => 'Pengunjung ini sudah tercatat di jadwal tersebut.'])->withInput();
        }

        $selesai = $kunjungan->status_tahap === 'selesai';
        $angkaBerubah = (float) $data['berat_badan'] !== (float) $kunjungan->berat_badan
            || (float) $data['tinggi_badan'] !== (float) $kunjungan->tinggi_badan
            || ($data['tensi'] ?? null) !== $kunjungan->tensi;

        $kembali = $selesai && $angkaBerubah;

        DB::transaction(function () use ($kunjungan, $data, $kembali) {
            $laporan = $kunjungan->laporan;

            $kunjungan->update($data + ($kembali
                ? ['status_tahap' => 'dasar', 'no_laporan' => null]
                : []));

            // Dikeluarkan dari laporan draft, jadi total laporan dihitung ulang
            if ($kembali && $laporan) {
                $laporan->hitungUlang();
            }
        });

        $pesan = 'Data dasar kunjungan berhasil diubah.';
        if ($kembali) {
            $pesan .= ' Kunjungan kembali ke antrian petugas untuk diperiksa ulang.';
        }

        return redirect()->route('riwayat.show', $kunjungan)->with('success', $pesan);
    }

    public function destroy(Kunjungan $kunjungan)
    {
        if ($tolak = $this->tolakJikaTerkunci($kunjungan)) {
            return $tolak;
        }

        if ($kunjungan->sudahDiperiksa()) {
            return back()->withErrors([
                'hapus' => 'Kunjungan ini sudah pernah diperiksa petugas, jadi tidak bisa dihapus.',
            ]);
        }

        $nik = $kunjungan->nik;
        $nama = $kunjungan->pengunjung->nama;
        $kunjungan->delete();

        return redirect()
            ->route('pengunjung.index', ['q' => $nik])
            ->with('success', 'Kunjungan ' . $nama . ' berhasil dihapus.');
    }

    private function tolakJikaTerkunci(Kunjungan $kunjungan): ?RedirectResponse
    {
        if ($kunjungan->terkunci()) {
            return redirect()
                ->route('riwayat.show', $kunjungan)
                ->withErrors(['kunci' => 'Laporan bulan ini sudah dikirim ke Puskesmas, jadi data kunjungan ini tidak bisa diubah.']);
        }

        return null;
    }
}
