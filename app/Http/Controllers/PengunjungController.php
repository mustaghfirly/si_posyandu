<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $kategori = $request->query('kategori');
        if (! in_array($kategori, ['balita', 'ibu_hamil', 'lansia'], true)) {
            $kategori = null;
        }

        $pengunjung = Pengunjung::query()
            ->when($kategori, fn($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn($query) => $query->where(function ($w) use ($q) {
                $w->where('nik', $q)->orWhere('nama', 'like', "%{$q}%");
            }))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $jumlah = Pengunjung::selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('pengunjung.index', compact('q', 'kategori', 'pengunjung', 'jumlah'));
    }

    public function create(Request $request)
    {
        return view('pengunjung.create', ['nik' => $request->query('nik')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:pengunjung,nik'],
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'kategori' => ['required', 'in:balita,ibu_hamil,lansia'],
            'no_whatsapp' => ['nullable', 'regex:/^[0-9+]{9,20}$/'],
            'nama_wali' => ['required_if:kategori,balita', 'nullable', 'string', 'max:255'],
        ]);

        Pengunjung::create($data);

        return redirect()
            ->route('pengunjung.index', ['q' => $data['nik']])
            ->with('success', 'Pengunjung berhasil didaftarkan.');
    }
}
