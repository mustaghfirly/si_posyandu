<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Pemeriksaan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pencarian dan filter --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('riwayat.index') }}" class="flex gap-3 items-end">
                    @if ($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <div class="flex-1">
                        <x-input-label for="q" value="NIK atau nama pengunjung" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block w-full"
                            :value="$cari" placeholder="Ketik NIK (16 angka) atau nama" />
                    </div>
                    <x-primary-button>Cari</x-primary-button>
                </form>

                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach (['semua' => 'Semua', 'balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                    @php
                    $aktif = $nilai === 'semua' ? $kategori === null : $kategori === $nilai;
                    $params = $nilai === 'semua' ? [] : ['kategori' => $nilai];
                    @endphp
                    <a href="{{ route('riwayat.index', $params) }}"
                        class="px-3 py-1.5 rounded-full text-sm border
                                  {{ $aktif ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Daftar kunjungan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($kunjungan->isEmpty())
                <p class="text-sm text-gray-500">Belum ada riwayat pemeriksaan yang cocok.</p>
                @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Tanggal</th>
                            <th>Nama</th>
                            <th>Kelompok</th>
                            <th>Ringkasan</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kunjungan as $k)
                        @php $kat = $k->pengunjung->kategori; @endphp
                        <tr class="border-b align-top">
                            <td class="py-2 whitespace-nowrap">{{ $k->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                {{ $k->pengunjung->nama }}
                                <div class="text-xs text-gray-500">{{ $k->pengunjung->nik }}</div>
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $kat)) }}</td>
                            <td class="text-gray-700">
                                BB {{ $k->berat_badan }} kg · TB {{ $k->tinggi_badan }} cm
                                @if ($k->tensi)
                                · Tensi {{ $k->tensi }}
                                @if (\App\Http\Controllers\PemeriksaanController::tensiTinggi($k->tensi))
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Tinggi</span>
                                @endif
                                @endif
                                @if ($k->status_tahap === 'selesai')
                                <div class="text-gray-500">
                                    @if ($kat === 'lansia' && $k->lansia)
                                    Gula darah {{ $k->lansia->gula_darah }} mg/dL
                                    @if ($k->lansia->gula_darah > $batasGula)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Tinggi</span>
                                    @endif
                                    @elseif ($kat === 'balita' && $k->balita)
                                    {{ $k->balita->status_gizi }}
                                    @elseif ($kat === 'ibu_hamil' && $k->bumil)
                                    {{ $k->bumil->usia_kehamilan }} minggu · LILA {{ $k->bumil->lila }} cm
                                    @endif
                                </div>
                                @endif
                            </td>
                            <td>
                                @if ($k->status_tahap === 'selesai')
                                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-800">Selesai</span>
                                @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">Menunggu petugas</span>
                                @endif
                                @if ($k->status_rujukan)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Dirujuk</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('riwayat.show', $k) }}" class="text-indigo-600 underline">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">{{ $kunjungan->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>