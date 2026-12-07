<?php

namespace App\Http\Middleware;

use App\Models\Pengunjung;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalPengunjung
{
    public function handle(Request $request, Closure $next): Response
    {
        $nik = $request->session()->get('portal_nik');
        $pengunjung = $nik ? Pengunjung::find($nik) : null;

        if (! $pengunjung) {
            $request->session()->forget('portal_nik');

            return redirect()->route('portal.login');
        }

        // Dipakai controller supaya tidak perlu mencari ulang
        $request->attributes->set('pengunjung', $pengunjung);

        return $next($request);
    }
}
