<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengunjung</h2>
            <a href="{{ route('pengunjung.create') }}"
                class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                Daftar pengunjung baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            {{-- Pencarian --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('pengunjung.index') }}" class="flex gap-3 items-end">
                    @if ($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <div class="flex-1">
                        <x-input-label for="q" value="NIK atau nama" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block w-full"
                            :value="$q" placeholder="Ketik NIK (16 angka) atau nama" autofocus />
                    </div>
                    <x-primary-button>Cari</x-primary-button>
                </form>

                {{-- Filter kelompok --}}
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach (['semua' => 'Semua', 'balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                    @php
                    $aktif = $nilai === 'semua' ? $kategori === null : $kategori === $nilai;
                    $total = $nilai === 'semua' ? $jumlah->sum() : ($jumlah[$nilai] ?? 0);
                    $params = $nilai === 'semua' ? [] : ['kategori' => $nilai];
                    @endphp
                    <a href="{{ route('pengunjung.index', $params) }}"
                        class="px-3 py-1.5 rounded-full text-sm border
                                  {{ $aktif ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $label }}
                        <span class="{{ $aktif ? 'text-gray-300' : 'text-gray-400' }}">{{ $total }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Daftar --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($pengunjung->isEmpty())
                @if ($q !== '')
                @php $nikCari = preg_match('/^\d{16}$/', $q) ? $q : null; @endphp
                <p class="font-semibold text-gray-900">Data tidak ditemukan</p>
                <p class="text-sm text-gray-600 mt-1">
                    Belum ada pengunjung dengan NIK atau nama tersebut. Daftarkan sebagai pengunjung baru.
                </p>
                <a href="{{ route('pengunjung.create', $nikCari ? ['nik' => $nikCari] : []) }}"
                    class="inline-block mt-4 px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                    {{ $nikCari ? 'Daftar dengan NIK ini' : 'Daftar pengunjung baru' }}
                </a>
                @else
                <p class="text-sm text-gray-500">Belum ada pengunjung di kelompok ini.</p>
                @endif
                @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">NIK</th>
                            <th>Nama</th>
                            <th>Kelompok</th>
                            <th>Usia</th>
                            <th>Wali</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengunjung as $p)
                        <tr class="border-b">
                            <td class="py-2">{{ $p->nik }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $p->kategori)) }}</td>
                            <td>{{ $p->tanggal_lahir->age }} tahun</td>
                            <td>{{ $p->nama_wali ?? '-' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('pengunjung.edit', $p) }}" class="text-gray-600 underline mr-3">Ubah</a>
                                <a href="{{ route('riwayat.index', ['q' => $p->nik]) }}" class="text-gray-600 underline mr-3">Riwayat</a>
                                <a href="{{ route('kunjungan.create', $p) }}" class="text-indigo-600 underline">Mulai pemeriksaan</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">{{ $pengunjung->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>