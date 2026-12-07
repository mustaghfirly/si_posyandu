<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\PemeriksaanBalita;
use App\Models\PemeriksaanBumil;
use App\Models\PemeriksaanLansia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PemeriksaanController extends Controller
{
    // Ambang batas alert. Gula darah dari dokumen analisis; batas tensi
    // perlu dikonfirmasi ke petugas kesehatan / Puskesmas.
    public const BATAS_GULA_DARAH = 200; // mg/dL, alert kalau LEBIH dari ini
    public const BATAS_SISTOLE = 140;    // mmHg, alert kalau sama dengan atau lebih
    public const BATAS_DIASTOLE = 90;    // mmHg, alert kalau sama dengan atau lebih

    public static function tensiTinggi(?string $tensi): bool
    {
        if (! $tensi || ! preg_match('/^(\d{2,3})\/(\d{2,3})$/', $tensi, $m)) {
            return false;
        }

        return (int) $m[1] >= self::BATAS_SISTOLE || (int) $m[2] >= self::BATAS_DIASTOLE;
    }

    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        if (! in_array($kategori, ['balita', 'ibu_hamil', 'lansia'], true)) {
            $kategori = null;
        }

        $antrian = Kunjungan::with(['pengunjung', 'jadwal'])
            ->where('status_tahap', 'dasar')
            ->when($kategori, fn($q) => $q->whereHas(
                'pengunjung',
                fn($p) => $p->where('kategori', $kategori)
            ))
            ->orderBy('created_at')
            ->get();

        return view('pemeriksaan.index', compact('antrian', 'kategori'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        if ($tolak = $this->tolakJikaTerkunci($kunjungan)) {
            return $tolak;
        }

        $kunjungan->load(['pengunjung', 'balita', 'bumil', 'lansia']);

        $riwayat = Kunjungan::with(['balita', 'bumil', 'lansia'])
            ->where('nik', $kunjungan->nik)
            ->where('no_kunjungan', '<>', $kunjungan->no_kunjungan)
            ->orderByDesc('tanggal')
            ->orderByDesc('no_kunjungan')
            ->limit(3)
            ->get();

        return view('pemeriksaan.edit', [
            'kunjungan' => $kunjungan,
            'riwayat' => $riwayat,
            'imt' => $this->hitungImt($kunjungan),
            'batasGula' => self::BATAS_GULA_DARAH,
            'batasSistole' => self::BATAS_SISTOLE,
            'batasDiastole' => self::BATAS_DIASTOLE,
            'tensiTinggi' => self::tensiTinggi($kunjungan->tensi),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        if ($tolak = $this->tolakJikaTerkunci($kunjungan)) {
            return $tolak;
        }

        $pengunjung = $kunjungan->pengunjung;

        $rules = ['keterangan' => ['nullable', 'string', 'max:1000']];

        $rules += match ($pengunjung->kategori) {
            'balita' => [
                'status_gizi' => ['required', 'string', 'max:50'],
                'imunisasi' => ['nullable', 'string', 'max:255'],
            ],
            'ibu_hamil' => [
                'usia_kehamilan' => ['required', 'integer', 'between:1,45'],
                'lila' => ['required', 'numeric', 'between:10,50'],
                'hasil_pemeriksaan' => ['required', 'string', 'max:1000'],
            ],
            'lansia' => [
                'gula_darah' => ['required', 'integer', 'between:20,1000'],
                'kolesterol' => ['nullable', 'integer', 'between:50,800'],
                'tes_mental' => ['nullable', 'string', 'max:255'],
                'hasil_screening' => ['nullable', 'string', 'max:255'],
                'status_imunisasi' => ['nullable', 'string', 'max:255'],
            ],
        };

        $data = $request->validate($rules);

        $rujukan = $request->boolean('status_rujukan');
        $pmt = $request->boolean('status_pmt');
        $keterangan = trim((string) ($data['keterangan'] ?? ''));

        // Kumpulkan semua alasan alert (gula darah dan/atau tensi)
        $alasan = [];

        if ($pengunjung->kategori === 'lansia' && $data['gula_darah'] > self::BATAS_GULA_DARAH) {
            $alasan[] = 'gula darah ' . $data['gula_darah'] . ' mg/dL melebihi ' . self::BATAS_GULA_DARAH . ' mg/dL';
        }

        if (self::tensiTinggi($kunjungan->tensi)) {
            $alasan[] = 'tensi ' . $kunjungan->tensi . ' mencapai batas '
                . self::BATAS_SISTOLE . '/' . self::BATAS_DIASTOLE;
        }

        // Ada nilai di atas batas: wajib ada rekomendasi atau rujukan
        if ($alasan && ! $rujukan && $keterangan === '') {
            return back()
                ->withErrors(['keterangan' => 'Ada nilai di atas batas (' . implode('; ', $alasan)
                    . '). Isi rekomendasi atau centang rujukan.'])
                ->withInput();
        }

        /** @var \App\Models\User $user */
        $user = $request->user();
        $petugas = $user->petugas;
        abort_if($petugas === null, 403, 'Akun ini belum terdaftar sebagai petugas.');

        DB::transaction(function () use ($kunjungan, $pengunjung, $data, $petugas, $rujukan, $pmt, $keterangan) {
            $kunjungan->update([
                'kode_petugas' => $petugas->kode_petugas,
                'keterangan' => $keterangan !== '' ? $keterangan : null,
                'status_rujukan' => $rujukan,
                'status_pmt' => $pmt,
                'status_tahap' => 'selesai',
            ]);

            $kunci = ['no_kunjungan' => $kunjungan->no_kunjungan];

            match ($pengunjung->kategori) {
                'balita' => PemeriksaanBalita::updateOrCreate(
                    $kunci,
                    Arr::only($data, ['status_gizi', 'imunisasi'])
                ),
                'ibu_hamil' => PemeriksaanBumil::updateOrCreate(
                    $kunci,
                    Arr::only($data, ['usia_kehamilan', 'lila', 'hasil_pemeriksaan'])
                ),
                'lansia' => PemeriksaanLansia::updateOrCreate(
                    $kunci,
                    Arr::only($data, ['gula_darah', 'kolesterol', 'tes_mental', 'hasil_screening', 'status_imunisasi'])
                        + ['imt' => $this->hitungImt($kunjungan)]
                ),
            };

            // Koreksi atas kunjungan yang sudah masuk laporan draft: perbarui totalnya
            $kunjungan->laporan?->hitungUlang();
        });

        $redirect = redirect()
            ->route('pemeriksaan.index')
            ->with('success', 'Pemeriksaan lanjutan untuk ' . $pengunjung->nama . ' tersimpan.');

        if ($alasan) {
            $redirect->with('peringatan', $pengunjung->nama . ': ' . implode('; ', $alasan) . '.');
        }

        return $redirect;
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

    private function hitungImt(Kunjungan $k): ?float
    {
        $berat = (float) $k->berat_badan;
        $tinggi = (float) $k->tinggi_badan;

        if ($berat <= 0 || $tinggi <= 0) {
            return null;
        }

        $meter = $tinggi / 100;

        return round($berat / ($meter * $meter), 1);
    }
}
