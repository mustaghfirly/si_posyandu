@php
$kat = $pengunjung->kategori;
$selesai = $kunjungan->status_tahap === 'selesai';
@endphp

<x-portal-layout judul="Detail Pemeriksaan" :pengunjung="$pengunjung">
    <div class="space-y-3">

        <a href="{{ route('portal.beranda') }}" class="text-sm text-teal-800 underline">&lsaquo; Kembali ke riwayat</a>

        <div class="flex items-center justify-between gap-2">
            <p class="font-bold">
                {{ $pengunjung->nama }} · {{ ucfirst(str_replace('_', ' ', $kat)) }}
            </p>
            <div class="flex flex-wrap justify-end gap-1">
                @if ($selesai)
                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-800">Selesai</span>
                @else
                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">Menunggu</span>
                @endif
                @if ($kunjungan->status_rujukan)
                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Dirujuk</span>
                @endif
            </div>
        </div>

        @if ($tensiTinggi || $gulaTinggi)
        <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 text-sm text-amber-900">
            <p class="font-semibold">Ada hasil yang melewati batas</p>
            <ul class="list-disc ml-5 mt-1">
                @if ($tensiTinggi)<li>Tensi {{ $kunjungan->tensi }}</li>@endif
                @if ($gulaTinggi)<li>Gula darah {{ $kunjungan->lansia->gula_darah }} mg/dL</li>@endif
            </ul>
            <p class="mt-2">Baca catatan petugas di bawah, dan hubungi petugas kesehatan bila ada pertanyaan.</p>
        </div>
        @endif

        {{-- Data umum --}}
        <div class="bg-white border border-gray-200 rounded-xl px-4 py-1 text-sm">
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-bold">{{ $kunjungan->tanggal->locale('id')->translatedFormat('d M Y') }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Berat badan</span>
                <span class="font-bold">{{ $kunjungan->berat_badan }} kg</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Tinggi badan</span>
                <span class="font-bold">{{ $kunjungan->tinggi_badan }} cm</span>
            </div>

            @if ($kunjungan->tensi)
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Tensi</span>
                <span class="font-bold {{ $tensiTinggi ? 'text-amber-700' : '' }}">{{ $kunjungan->tensi }} mmHg</span>
            </div>
            @endif

            @if ($selesai)
            @if ($kat === 'balita')
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Status gizi</span>
                <span class="font-bold">{{ $kunjungan->balita?->status_gizi ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Imunisasi terakhir</span>
                <span class="font-bold">{{ $kunjungan->balita?->imunisasi ?? '-' }}</span>
            </div>
            @endif

            @if ($kat === 'ibu_hamil')
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Usia kehamilan</span>
                <span class="font-bold">{{ $kunjungan->bumil?->usia_kehamilan ?? '-' }} minggu</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">LILA</span>
                <span class="font-bold">{{ $kunjungan->bumil?->lila ?? '-' }} cm</span>
            </div>
            <div class="flex justify-between gap-4 py-3 border-b border-gray-100">
                <span class="text-gray-500 shrink-0">Hasil pemeriksaan</span>
                <span class="font-bold text-right">{{ $kunjungan->bumil?->hasil_pemeriksaan ?? '-' }}</span>
            </div>
            @endif

            @if ($kat === 'lansia')
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">IMT</span>
                <span class="font-bold">{{ $kunjungan->lansia?->imt ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Gula darah</span>
                <span class="font-bold {{ $gulaTinggi ? 'text-amber-700' : '' }}">{{ $kunjungan->lansia?->gula_darah ?? '-' }} mg/dL</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Kolesterol</span>
                <span class="font-bold">{{ $kunjungan->lansia?->kolesterol ? $kunjungan->lansia->kolesterol . ' mg/dL' : '-' }}</span>
            </div>
            <div class="flex justify-between gap-4 py-3 border-b border-gray-100">
                <span class="text-gray-500 shrink-0">Tes mental emosional</span>
                <span class="font-bold text-right">{{ $kunjungan->lansia?->tes_mental ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4 py-3 border-b border-gray-100">
                <span class="text-gray-500 shrink-0">Hasil screening</span>
                <span class="font-bold text-right">{{ $kunjungan->lansia?->hasil_screening ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4 py-3 border-b border-gray-100">
                <span class="text-gray-500 shrink-0">Status imunisasi</span>
                <span class="font-bold text-right">{{ $kunjungan->lansia?->status_imunisasi ?? '-' }}</span>
            </div>
            @endif

            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">PMT</span>
                <span class="font-bold">{{ $kunjungan->status_pmt ? 'Sudah diberikan' : 'Belum' }}</span>
            </div>
            <div class="flex justify-between py-3">
                <span class="text-gray-500">Rujukan</span>
                <span class="font-bold">{{ $kunjungan->status_rujukan ? 'Ya' : 'Tidak' }}</span>
            </div>
            @else
            <div class="py-3 text-gray-600">
                Pemeriksaan lanjutan oleh petugas kesehatan belum dilakukan.
            </div>
            @endif
        </div>

        @if ($selesai)
        <div class="{{ $kunjungan->keterangan ? 'bg-amber-50 border-amber-300' : 'bg-teal-50 border-teal-100' }} border rounded-xl p-4 text-sm">
            <p class="font-bold text-gray-900">Catatan petugas</p>
            <p class="text-gray-700 mt-1">{{ $kunjungan->keterangan ?: 'Tidak ada catatan khusus.' }}</p>
        </div>
        @endif

        <a href="{{ route('portal.beranda') }}"
            class="block text-center border border-teal-700 text-teal-800 font-semibold rounded-lg py-3 text-sm">
            Kembali ke riwayat
        </a>
    </div>
</x-portal-layout>