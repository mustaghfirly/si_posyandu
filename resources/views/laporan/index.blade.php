<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Bulanan</h2>
    </x-slot>

    @php
    $namaBulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $labelStatus = [
    'draft' => ['Draft', 'bg-gray-100 text-gray-700'],
    'terkirim' => ['Terkirim ke Puskesmas', 'bg-blue-100 text-blue-800'],
    'diterima' => ['Diterima Puskesmas', 'bg-green-100 text-green-800'],
    ];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            {{-- Buat laporan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-1">Buat laporan</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Laporan dihitung dari kunjungan yang sudah selesai diperiksa petugas pada bulan yang dipilih.
                    Laporan yang masih berstatus draft bisa dibuat ulang untuk memperbarui angkanya.
                </p>

                <form method="POST" action="{{ route('laporan.store') }}" class="flex flex-wrap gap-3 items-end">
                    @csrf
                    <div>
                        <x-input-label for="periode_bulan" value="Bulan" />
                        <select id="periode_bulan" name="periode_bulan"
                            class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach ($namaBulan as $no => $nama)
                            <option value="{{ $no }}" @selected((int) old('periode_bulan', now()->month) === $no)>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="periode_tahun" value="Tahun" />
                        <x-text-input id="periode_tahun" name="periode_tahun" type="number" class="mt-1 block w-28"
                            :value="old('periode_tahun', now()->year)" required />
                    </div>
                    <x-primary-button>Buat laporan</x-primary-button>
                </form>
                <x-input-error :messages="$errors->get('periode_bulan')" class="mt-2" />
                <x-input-error :messages="$errors->get('periode_tahun')" class="mt-2" />
            </div>

            {{-- Daftar laporan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Daftar laporan</h3>

                @if ($laporan->isEmpty())
                <p class="text-sm text-gray-500">Belum ada laporan yang dibuat.</p>
                @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Periode</th>
                            <th>Total kunjungan</th>
                            <th>Perlu rujukan</th>
                            <th>Status</th>
                            <th>Dikirim</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan as $l)
                        @php [$teks, $kelas] = $labelStatus[$l->status_kirim]; @endphp
                        <tr class="border-b">
                            <td class="py-2">{{ $l->periode }}</td>
                            <td>{{ $l->total_kunjungan }}</td>
                            <td>{{ $l->total_rujukan }}</td>
                            <td><span class="text-xs px-2 py-0.5 rounded-full {{ $kelas }}">{{ $teks }}</span></td>
                            <td>{{ $l->dikirim_pada?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-right">
                                <a href="{{ route('laporan.show', $l) }}" class="text-indigo-600 underline">Lihat</a>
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