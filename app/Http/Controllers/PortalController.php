<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('portal_nik')) {
            return redirect()->route('portal.beranda');
        }

        return view('portal.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16'],
            'tanggal_lahir' => ['required', 'date'],
        ]);

        $kunciNik = 'portal-nik|' . $data['nik'] . '|' . $request->ip();
        $kunciIp = 'portal-ip|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunciNik, 5) || RateLimiter::tooManyAttempts($kunciIp, 20)) {
            $detik = max(RateLimiter::availableIn($kunciNik), RateLimiter::availableIn($kunciIp));

            throw ValidationException::withMessages([
                'nik' => 'Terlalu banyak percobaan. Coba lagi dalam ' . max(1, (int) ceil($detik / 60)) . ' menit.',
            ]);
        }

        $pengunjung = Pengunjung::find($data['nik']);

        $cocok = $pengunjung
            && $pengunjung->tanggal_lahir->toDateString() === Carbon::parse($data['tanggal_lahir'])->toDateString();

        if (! $cocok) {
            RateLimiter::hit($kunciNik, 900);
            RateLimiter::hit($kunciIp, 900);

            // Pesan sama untuk NIK tidak terdaftar maupun tanggal lahir salah
            throw ValidationException::withMessages([
                'nik' => 'NIK atau tanggal lahir tidak cocok.',
            ]);
        }

        RateLimiter::clear($kunciNik);

        $request->session()->regenerate();
        $request->session()->put('portal_nik', $pengunjung->nik);

        return redirect()->route('portal.beranda');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('portal_nik');
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }

    public function beranda(Request $request)
    {
        /** @var Pengunjung $pengunjung */
        $pengunjung = $request->attributes->get('pengunjung');

        $kunjungan = $pengunjung->kunjungan()
            ->with(['balita', 'bumil', 'lansia'])
            ->orderByDesc('tanggal')
            ->orderByDesc('no_kunjungan')
            ->paginate(10);

        return view('portal.beranda', [
            'pengunjung' => $pengunjung,
            'kunjungan' => $kunjungan,
            'batasGula' => PemeriksaanController::BATAS_GULA_DARAH,
        ]);
    }

    public function show(Request $request, Kunjungan $kunjungan)
    {
        /** @var Pengunjung $pengunjung */
        $pengunjung = $request->attributes->get('pengunjung');

        // Pengunjung hanya boleh melihat kunjungannya sendiri
        abort_unless($kunjungan->nik === $pengunjung->nik, 404);

        $kunjungan->load(['balita', 'bumil', 'lansia']);

        return view('portal.show', [
            'pengunjung' => $pengunjung,
            'kunjungan' => $kunjungan,
            'batasGula' => PemeriksaanController::BATAS_GULA_DARAH,
            'tensiTinggi' => PemeriksaanController::tensiTinggi($kunjungan->tensi),
            'gulaTinggi' => $pengunjung->kategori === 'lansia'
                && $kunjungan->lansia
                && $kunjungan->lansia->gula_darah > PemeriksaanController::BATAS_GULA_DARAH,
        ]);
    }
}
