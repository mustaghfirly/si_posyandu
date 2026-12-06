<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Jadwal</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3">

            @if (session('success'))
            <div class="lg:col-span-3 rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->has('hapus'))
            <div class="lg:col-span-3 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                {{ $errors->first('hapus') }}
            </div>
            @endif

            {{-- Daftar jadwal --}}
            <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Jadwal posyandu</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Kode</th>
                            <th>Tanggal</th>
                            <th>Sasaran</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwal as $j)
                        <tr class="border-b">
                            <td class="py-2">{{ $j->kode }}</td>
                            <td>{{ $j->tgl_posyandu->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                {{ collect($j->sasaran_posyandu)->map(fn ($s) => ucfirst(str_replace('_', ' ', $s)))->implode(', ') }}
                            </td>
                            <td>{{ $j->tgl_posyandu->gte(today()) ? 'Akan datang' : 'Selesai' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('jadwal.edit', $j) }}" class="text-indigo-600 underline">Ubah</a>

                                @if ($j->kunjungan_count === 0)
                                <form method="POST" action="{{ route('jadwal.destroy', $j) }}" class="inline"
                                    onsubmit="return confirm('Hapus jadwal {{ $j->kode }}? Tindakan ini tidak bisa dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 text-red-600 underline">Hapus</button>
                                </form>
                                @else
                                <span class="ml-3 text-xs text-gray-400">{{ $j->kunjungan_count }} kunjungan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">Belum ada jadwal.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Form tambah jadwal --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('jadwal.store') }}" class="space-y-4">
                    @csrf
                    <h3 class="font-semibold text-gray-900">Buat jadwal baru</h3>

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

                    <x-primary-button>Simpan jadwal</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>