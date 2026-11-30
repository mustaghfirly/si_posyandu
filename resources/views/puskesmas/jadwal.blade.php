<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Posyandu</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3">

            @if (session('success'))
            <div class="lg:col-span-3 rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            {{-- Daftar jadwal --}}
            <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Jadwal yang sudah ada</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Kode</th>
                            <th>Tanggal</th>
                            <th>Sasaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwal as $j)
                        <tr class="border-b">
                            <td class="py-2">{{ $j->kode }}</td>
                            <td>{{ $j->tgl_posyandu->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>{{ collect($j->sasaran_posyandu)->map(fn ($s) => ucfirst(str_replace('_', ' ', $s)))->implode(', ') }}</td>
                            <td>{{ $j->tgl_posyandu->gte(today()) ? 'Akan datang' : 'Selesai' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">Belum ada jadwal.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Form informasikan jadwal --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('puskesmas.jadwal.store') }}" class="space-y-4">
                    @csrf
                    <h3 class="font-semibold text-gray-900">Informasikan jadwal berikutnya</h3>

                    <div>
                        <x-input-label for="tgl_posyandu" value="Tanggal pelaksanaan" />
                        <x-text-input id="tgl_posyandu" name="tgl_posyandu" type="date"
                            class="mt-1 block w-full" :value="old('tgl_posyandu')" required />
                        <x-input-error :messages="$errors->get('tgl_posyandu')" class="mt-2" />
                    </div>

                    <div>
                        <span class="block font-medium text-sm text-gray-700">Sasaran</span>
                        @foreach (['balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                        <label class="flex items-center gap-2 mt-2 text-sm">
                            <input type="checkbox" name="sasaran_posyandu[]" value="{{ $nilai }}"
                                class="rounded border-gray-300 text-indigo-600"
                                @checked(in_array($nilai, old('sasaran_posyandu', [])))>
                            {{ $label }}
                        </label>
                        @endforeach
                        <x-input-error :messages="$errors->get('sasaran_posyandu')" class="mt-2" />
                    </div>

                    <x-primary-button>Kirim ke posyandu</x-primary-button>
                    <p class="text-xs text-gray-500">Jadwal ini langsung terlihat oleh kader di menu Jadwal.</p>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>