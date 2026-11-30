<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Posyandu {{ $laporan->periode }}</h2>
    </x-slot>

    @php
    $labelStatus = [
    'terkirim' => ['Baru masuk', 'bg-amber-100 text-amber-800'],
    'diterima' => ['Diterima', 'bg-green-100 text-green-800'],
    ];
    [$teks, $kelas] = $labelStatus[$laporan->status_kirim];
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('puskesmas.laporan.index') }}" class="text-sm text-gray-600 underline print:hidden">&larr; Kembali ke laporan masuk</a>

            @if (session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800 print:hidden">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-800 print:hidden">
                {{ $errors->first() }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold text-gray-900 text-lg">Laporan posyandu · {{ $laporan->periode }}</p>
                        <p class="text-sm text-gray-600">
                            Dikirim {{ $laporan->dikirim_pada?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $kelas }}">{{ $teks }}</span>
                </div>

                <table class="w-full text-sm mt-6">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Kelompok sasaran</th>
                            <th>Jumlah kunjungan</th>
                            <th>Perlu rujukan</th>
                            <th>PMT diberikan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekap as $baris)
                        <tr class="border-b">
                            <td class="py-2">{{ $baris['label'] }}</td>
                            <td>{{ $baris['jumlah'] }}</td>
                            <td>{{ $baris['rujukan'] }}</td>
                            <td>{{ $baris['pmt'] }}</td>
                        </tr>
                        @endforeach
                        <tr class="font-semibold">
                            <td class="py-2">Total</td>
                            <td>{{ $rekap->sum('jumlah') }}</td>
                            <td>{{ $rekap->sum('rujukan') }}</td>
                            <td>{{ $rekap->sum('pmt') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-3 print:hidden">
                <button type="button" onclick="window.print()"
                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-50">
                    Cetak / simpan PDF
                </button>

                <a href="{{ route('laporan.csv', $laporan) }}"
                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-50">
                    Ekspor Excel
                </a>

                @if ($laporan->status_kirim === 'terkirim')
                <form method="POST" action="{{ route('puskesmas.laporan.terima', $laporan) }}">
                    @csrf
                    <x-primary-button>Tandai diterima</x-primary-button>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>