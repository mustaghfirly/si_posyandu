<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private const KELOMPOK = [
        'balita' => 'Balita',
        'ibu_hamil' => 'Ibu hamil',
        'lansia' => 'Lansia',
    ];

    public function index()
    {
        $laporan = Laporan::orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->get();

        return view('laporan.index', compact('laporan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode_bulan' => ['required', 'integer', 'between:1,12'],
            'periode_tahun' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $bulan = (int) $data['periode_bulan'];
        $tahun = (int) $data['periode_tahun'];

        $awal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $ada = Laporan::where('periode_bulan', $bulan)->where('periode_tahun', $tahun)->first();
        if ($ada && $ada->status_kirim !== 'draft') {
            return back()
                ->withErrors(['periode_bulan' => 'Laporan bulan ini sudah dikirim, tidak bisa dibuat ulang.'])
                ->withInput();
        }

        $selesai = Kunjungan::where('status_tahap', 'selesai')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()]);

        if ((clone $selesai)->count() === 0) {
            return back()
                ->withErrors(['periode_bulan' => 'Belum ada kunjungan yang selesai diperiksa pada bulan tersebut.'])
                ->withInput();
        }

        $laporan = DB::transaction(function () use ($bulan, $tahun, $awal, $akhir) {
            $laporan = Laporan::firstOrCreate(
                ['periode_bulan' => $bulan, 'periode_tahun' => $tahun],
                ['status_kirim' => 'draft']
            );

            // Lepas hasil hitung sebelumnya, lalu hitung ulang dari data terbaru
            Kunjungan::where('no_laporan', $laporan->no_laporan)->update(['no_laporan' => null]);

            Kunjungan::where('status_tahap', 'selesai')
                ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
                ->update(['no_laporan' => $laporan->no_laporan]);

            $laporan->update([
                'total_kunjungan' => Kunjungan::where('no_laporan', $laporan->no_laporan)->count(),
                'total_rujukan' => Kunjungan::where('no_laporan', $laporan->no_laporan)
                    ->where('status_rujukan', true)->count(),
            ]);

            return $laporan;
        });

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Laporan ' . $laporan->periode . ' berhasil dibuat.');
    }

    public function show(Laporan $laporan)
    {
        return view('laporan.show', [
            'laporan' => $laporan,
            'rekap' => $this->rekap($laporan),
            'menunggu' => $this->jumlahMenunggu($laporan),
        ]);
    }

    public function kirim(Laporan $laporan)
    {
        if ($laporan->status_kirim !== 'draft') {
            return back()->withErrors(['kirim' => 'Laporan ini sudah dikirim.']);
        }

        if ($laporan->total_kunjungan === 0) {
            return back()->withErrors(['kirim' => 'Laporan masih kosong, tidak bisa dikirim.']);
        }

        $laporan->update([
            'status_kirim' => 'terkirim',
            'dikirim_pada' => now(),
        ]);

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Laporan ' . $laporan->periode . ' sudah dikirim ke Puskesmas.');
    }

    public function csv(Laporan $laporan): StreamedResponse
    {
        $rekap = $this->rekap($laporan);
        $nama = sprintf('laporan-posyandu-%04d-%02d.csv', $laporan->periode_tahun, $laporan->periode_bulan);

        return response()->streamDownload(function () use ($laporan, $rekap) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // penanda UTF-8 agar Excel membaca huruf dengan benar

            // Titik koma sebagai pemisah, supaya terbuka rapi di Excel berbahasa Indonesia
            $tulis = fn(array $baris) => fputcsv($out, $baris, ';', '"', '\\');

            $tulis(['Laporan bulanan posyandu']);
            $tulis(['Periode', $laporan->periode]);
            $tulis(['Status', ucfirst($laporan->status_kirim)]);
            $tulis([]);
            $tulis(['Kelompok sasaran', 'Jumlah kunjungan', 'Perlu rujukan', 'PMT diberikan']);

            foreach ($rekap as $baris) {
                $tulis([$baris['label'], $baris['jumlah'], $baris['rujukan'], $baris['pmt']]);
            }

            $tulis(['Total', $rekap->sum('jumlah'), $rekap->sum('rujukan'), $rekap->sum('pmt')]);

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Rekap per kelompok sasaran dari kunjungan yang terhubung ke laporan ini
    private function rekap(Laporan $laporan): Collection
    {
        $baris = Kunjungan::query()
            ->select(
                'pengunjung.kategori',
                DB::raw('count(*) as jumlah'),
                DB::raw('sum(kunjungan.status_rujukan) as rujukan'),
                DB::raw('sum(kunjungan.status_pmt) as pmt')
            )
            ->join('pengunjung', 'pengunjung.nik', '=', 'kunjungan.nik')
            ->where('kunjungan.no_laporan', $laporan->no_laporan)
            ->groupBy('pengunjung.kategori')
            ->get()
            ->keyBy('kategori');

        return collect(self::KELOMPOK)->map(fn($label, $kunci) => [
            'label' => $label,
            'jumlah' => (int) ($baris[$kunci]->jumlah ?? 0),
            'rujukan' => (int) ($baris[$kunci]->rujukan ?? 0),
            'pmt' => (int) ($baris[$kunci]->pmt ?? 0),
        ])->values();
    }

    // Kunjungan di bulan itu yang belum diperiksa petugas (tidak ikut dihitung)
    private function jumlahMenunggu(Laporan $laporan): int
    {
        $awal = Carbon::create($laporan->periode_tahun, $laporan->periode_bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        return Kunjungan::where('status_tahap', 'dasar')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->count();
    }
}
