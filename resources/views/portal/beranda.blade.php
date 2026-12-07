@php
$kat = $pengunjung->kategori;
$judul = match ($kat) {
'balita' => 'Riwayat Balita',
'ibu_hamil' => 'Riwayat Ibu Hamil',
default => 'Riwayat Lansia',
};

$adaNilaiTinggi = function ($k) use ($kat, $batasGula) {
return \App\Http\Controllers\PemeriksaanController::tensiTinggi($k->tensi)
|| ($kat === 'lansia' && $k->lansia && $k->lansia->gula_darah > $batasGula);
};

$terakhir = $kunjungan->onFirstPage() ? $kunjungan->first() : null;
@endphp

<x-portal-layout :judul="$judul" :pengunjung="$pengunjung">
    <div class="space-y-3">

        {{-- Ringkasan pemeriksaan terakhir --}}
        @if ($terakhir)
        @if ($terakhir->status_tahap !== 'selesai')
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-sm">
            <p class="font-semibold text-gray-900">Pemeriksaan terakhir belum selesai</p>
            <p class="text-gray-600 mt-1">Menunggu pemeriksaan lanjutan oleh petugas kesehatan.</p>
        </div>
        @elseif ($terakhir->status_rujukan || $adaNilaiTinggi($terakhir))
        <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 text-sm">
            <p class="font-semibold text-amber-900">Pemeriksaan terakhir perlu tindak lanjut</p>
            <p class="text-amber-900 mt-1">
                {{ $terakhir->keterangan ?: 'Ada hasil yang melewati batas. Hubungi petugas kesehatan untuk penjelasan.' }}
            </p>
        </div>
        @else
        <div class="bg-teal-50 border border-teal-100 rounded-xl p-4 text-sm">
            <p class="font-semibold text-gray-900">Pemeriksaan terakhir sudah selesai</p>
            <p class="text-gray-700 mt-1">
                Tidak ada hasil yang melewati batas. Datang kembali pada jadwal posyandu berikutnya.
            </p>
        </div>
        @endif
        @endif

        <h2 class="font-bold text-gray-900 pt-2">Riwayat pemeriksaan</h2>

        @forelse ($kunjungan as $k)
        @php $tinggi = $adaNilaiTinggi($k); @endphp
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="flex items-center justify-between gap-2">
                <p class="font-bold">{{ $k->tanggal->locale('id')->translatedFormat('d M Y') }}</p>
                <div class="flex flex-wrap justify-end gap-1">
                    @if ($k->status_tahap !== 'selesai')
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">Menunggu</span>
                    @else
                    <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-800">Selesai</span>
                    @endif
                    @if ($k->status_rujukan)
                    <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Dirujuk</span>
                    @endif
                    @if ($tinggi)
                    <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Perlu perhatian</span>
                    @endif
                </div>
            </div>

            <p class="text-sm text-gray-600 mt-2">
                @if ($kat === 'lansia')
                Tensi {{ $k->tensi ?? '-' }}
                @if ($k->lansia) · Gula darah {{ $k->lansia->gula_darah }} mg/dL @endif
                @if ($k->lansia && $k->lansia->imt) · IMT {{ $k->lansia->imt }} @endif
                @elseif ($kat === 'balita')
                Berat {{ $k->berat_badan }} kg · Tinggi {{ $k->tinggi_badan }} cm
                @if ($k->balita) · {{ $k->balita->status_gizi }} @endif
                @else
                @if ($k->bumil) {{ $k->bumil->usia_kehamilan }} minggu · LILA {{ $k->bumil->lila }} cm · @endif
                Tensi {{ $k->tensi ?? '-' }}
                @endif
            </p>

            <a href="{{ route('portal.kunjungan', $k) }}"
                class="inline-block mt-3 text-sm font-semibold text-teal-800 underline">
                Lihat detail &rsaquo;
            </a>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-sm text-gray-600">
            Belum ada riwayat pemeriksaan.
        </div>
        @endforelse

        <div>{{ $kunjungan->links() }}</div>
    </div>
</x-portal-layout>