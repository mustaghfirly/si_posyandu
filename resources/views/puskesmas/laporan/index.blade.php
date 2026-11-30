<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Masuk</h2>
    </x-slot>

    @php
    $labelStatus = [
    'terkirim' => ['Baru masuk', 'bg-amber-100 text-amber-800'],
    'diterima' => ['Diterima', 'bg-green-100 text-green-800'],
    ];
    $baru = $laporan->where('status_kirim', 'terkirim')->count();
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            @if ($baru > 0)
            <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                Ada {{ $baru }} laporan baru yang belum ditandai diterima.
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600 mb-4">Laporan bulanan yang dikirim kader posyandu.</p>

                @if ($laporan->isEmpty())
                <p class="text-sm text-gray-500">Belum ada laporan yang masuk.</p>
                @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Periode</th>
                            <th>Total kunjungan</th>
                            <th>Perlu rujukan</th>
                            <th>Dikirim</th>
                            <th>Status</th>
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
                            <td>{{ $l->dikirim_pada?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                            <td><span class="text-xs px-2 py-0.5 rounded-full {{ $kelas }}">{{ $teks }}</span></td>
                            <td class="text-right">
                                <a href="{{ route('puskesmas.laporan.show', $l) }}" class="text-indigo-600 underline">Lihat</a>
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