<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pemeriksaan</h2>
    </x-slot>

    @php
    $p = $kunjungan->pengunjung;
    $kat = $p->kategori;
    $selesai = $kunjungan->status_tahap === 'selesai';
    $gulaTinggi = $kat === 'lansia' && $kunjungan->lansia && $kunjungan->lansia->gula_darah > $batasGula;
    $terkunci = $kunjungan->terkunci();
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('riwayat.index', ['q' => $p->nik]) }}" class="text-sm text-gray-600 underline">
                &larr; Kembali ke riwayat {{ $p->nama }}
            </a>

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
            @endif

            {{-- Identitas --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold text-gray-900 text-lg">{{ $p->nama }}</p>
                        <p class="text-sm text-gray-600">
                            NIK {{ $p->nik }} · {{ ucfirst(str_replace('_', ' ', $kat)) }} · {{ $p->tanggal_lahir->age }} tahun
                        </p>
                    </div>
                    <div class="text-right space-y-1">
                        @if ($selesai)
                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Selesai</span>
                        @else
                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-700">Menunggu petugas</span>
                        @endif
                        @if ($kunjungan->status_rujukan)
                        <span class="text-xs px-2 py-1 rounded-full bg-amber-100 text-amber-800">Dirujuk</span>
                        @endif
                        @if ($terkunci)
                        <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800">Terkunci</span>
                        @endif
                    </div>
                </div>

                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Tanggal</dt>
                        <dd class="font-medium">{{ $kunjungan->tanggal->locale('id')->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Jadwal</dt>
                        <dd class="font-medium">{{ $kunjungan->jadwal->kode }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Diperiksa kader</dt>
                        <dd class="font-medium">{{ $kunjungan->kader?->nama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Petugas kesehatan</dt>
                        <dd class="font-medium">{{ $kunjungan->petugas?->nama ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            @if ($tensiTinggi || $gulaTinggi)
            <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                <p class="font-semibold">Ada nilai di atas batas</p>
                <ul class="list-disc ml-5">
                    @if ($tensiTinggi)<li>Tensi {{ $kunjungan->tensi }}</li>@endif
                    @if ($gulaTinggi)<li>Gula darah {{ $kunjungan->lansia->gula_darah }} mg/dL (batas {{ $batasGula }})</li>@endif
                </ul>
            </div>
            @endif

            {{-- Data dasar (kader) --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Pemeriksaan dasar (kader)</h3>
                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Berat badan</dt>
                        <dd class="font-medium">{{ $kunjungan->berat_badan }} kg</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tinggi badan</dt>
                        <dd class="font-medium">{{ $kunjungan->tinggi_badan }} cm</dd>
                    </div>
                    @if ($kunjungan->tensi)
                    <div>
                        <dt class="text-gray-500">Tensi</dt>
                        <dd class="font-medium {{ $tensiTinggi ? 'text-amber-700' : '' }}">{{ $kunjungan->tensi }}</dd>
                    </div>
                    @endif
                    @if ($kat === 'lansia')
                    <div>
                        <dt class="text-gray-500">IMT</dt>
                        <dd class="font-medium">{{ $kunjungan->lansia?->imt ?? $imt ?? '-' }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Hasil lanjutan (petugas) --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Pemeriksaan lanjutan (petugas kesehatan)</h3>

                @if (! $selesai)
                <p class="text-sm text-gray-500">Belum diperiksa petugas kesehatan.</p>
                @else
                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    @if ($kat === 'balita')
                    <div>
                        <dt class="text-gray-500">Status gizi</dt>
                        <dd class="font-medium">{{ $kunjungan->balita?->status_gizi ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Imunisasi terakhir</dt>
                        <dd class="font-medium">{{ $kunjungan->balita?->imunisasi ?? '-' }}</dd>
                    </div>
                    @endif

                    @if ($kat === 'ibu_hamil')
                    <div>
                        <dt class="text-gray-500">Usia kehamilan</dt>
                        <dd class="font-medium">{{ $kunjungan->bumil?->usia_kehamilan ?? '-' }} minggu</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">LILA</dt>
                        <dd class="font-medium">{{ $kunjungan->bumil?->lila ?? '-' }} cm</dd>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <dt class="text-gray-500">Hasil pemeriksaan kehamilan</dt>
                        <dd class="font-medium">{{ $kunjungan->bumil?->hasil_pemeriksaan ?? '-' }}</dd>
                    </div>
                    @endif

                    @if ($kat === 'lansia')
                    <div>
                        <dt class="text-gray-500">Gula darah</dt>
                        <dd class="font-medium {{ $gulaTinggi ? 'text-amber-700' : '' }}">{{ $kunjungan->lansia?->gula_darah ?? '-' }} mg/dL</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kolesterol</dt>
                        <dd class="font-medium">{{ $kunjungan->lansia?->kolesterol ?? '-' }}{{ $kunjungan->lansia?->kolesterol ? ' mg/dL' : '' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tes mental emosional</dt>
                        <dd class="font-medium">{{ $kunjungan->lansia?->tes_mental ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Hasil screening</dt>
                        <dd class="font-medium">{{ $kunjungan->lansia?->hasil_screening ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status imunisasi</dt>
                        <dd class="font-medium">{{ $kunjungan->lansia?->status_imunisasi ?? '-' }}</dd>
                    </div>
                    @endif

                    <div>
                        <dt class="text-gray-500">Rujukan</dt>
                        <dd class="font-medium">{{ $kunjungan->status_rujukan ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">PMT</dt>
                        <dd class="font-medium">{{ $kunjungan->status_pmt ? 'Sudah diberikan' : 'Belum' }}</dd>
                    </div>
                </dl>

                <div class="mt-4 text-sm">
                    <p class="text-gray-500">Rekomendasi / keterangan petugas</p>
                    <p class="font-medium">{{ $kunjungan->keterangan ?? '-' }}</p>
                </div>
                @endif
            </div>

            {{-- Koreksi data --}}
            @if ($terkunci)
            <div class="rounded-md bg-blue-50 border border-blue-200 p-4 text-sm text-blue-900">
                Kunjungan ini sudah masuk laporan yang dikirim ke Puskesmas, jadi datanya terkunci dan tidak bisa diubah.
            </div>
            @else
            <div class="flex flex-wrap items-center gap-3">
                @role('kader')
                <a href="{{ route('kunjungan.edit', $kunjungan) }}"
                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-50">
                    Ubah data dasar
                </a>

                @if (! $kunjungan->sudahDiperiksa())
                <form method="POST" action="{{ route('kunjungan.destroy', $kunjungan) }}"
                    onsubmit="return confirm('Hapus kunjungan ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-white border border-red-300 text-red-700 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-red-50">
                        Hapus kunjungan
                    </button>
                </form>
                @endif
                @endrole

                @role('petugas_kesehatan')
                <a href="{{ route('pemeriksaan.edit', $kunjungan) }}"
                    class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                    {{ $selesai ? 'Koreksi hasil pemeriksaan' : 'Periksa sekarang' }}
                </a>
                @endrole
            </div>
            @endif
        </div>
    </div>
</x-app-layout>