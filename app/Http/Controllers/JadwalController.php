<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::orderByDesc('tgl_posyandu')->get();

        return view('jadwal.index', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tgl_posyandu' => ['required', 'date'],
            'sasaran_posyandu' => ['required', 'array', 'min:1'],
            'sasaran_posyandu.*' => ['in:balita,ibu_hamil,lansia'],
        ]);

        Jadwal::create($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil disimpan.');
    }
}
