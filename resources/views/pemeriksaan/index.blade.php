<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pemeriksaan Lanjutan (Petugas)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            @if (session('peringatan'))
            <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                <p class="font-semibold">Perlu perhatian</p>
                <p>{{ session('peringatan') }}</p>
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600 mb-4">
                    Kunjungan yang sudah diperiksa kader dan menunggu pemeriksaan lanjutan.
                </p>

                {{-- Filter kelompok --}}
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach (['semua' => 'Semua', 'balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                    @php
                    $aktif = $nilai === 'semua' ? $kategori === null : $kategori === $nilai;
                    $params = $nilai === 'semua' ? [] : ['kategori' => $nilai];
                    @endphp
                    <a href="{{ route('pemeriksaan.index', $params) }}"
                        class="px-3 py-1.5 rounded-full text-sm border
                                  {{ $aktif ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>

                @if ($antrian->isEmpty())
                <p class="text-sm text-gray-500">Tidak ada kunjungan yang menunggu pemeriksaan lanjutan.</p>
                @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Nama</th>
                            <th>Kelompok</th>
                            <th>Jadwal</th>
                            <th>BB / TB</th>
                            <th>Tensi</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($antrian as $k)
                        <tr class="border-b">
                            <td class="py-2">{{ $k->pengunjung->nama }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $k->pengunjung->kategori)) }}</td>
                            <td>{{ $k->jadwal->kode }} · {{ $k->jadwal->tgl_posyandu->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>{{ $k->berat_badan }} kg / {{ $k->tinggi_badan }} cm</td>
                            <td>
                                {{ $k->tensi ?? '-' }}
                                @if (\App\Http\Controllers\PemeriksaanController::tensiTinggi($k->tensi))
                                <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Tinggi</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('pemeriksaan.edit', $k) }}" class="text-indigo-600 underline">Periksa</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>