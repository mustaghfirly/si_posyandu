<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Jadwal {{ $jadwal->kode }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($jadwal->kunjungan_count > 0)
            <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                Jadwal ini sudah dipakai {{ $jadwal->kunjungan_count }} kunjungan. Mengubah tanggal jadwal tidak
                mengubah tanggal kunjungan yang sudah tercatat.
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('jadwal.update', $jadwal) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="tgl_posyandu" value="Tanggal pelaksanaan" />
                        <x-text-input id="tgl_posyandu" name="tgl_posyandu" type="date" class="mt-1 block w-full"
                            :value="old('tgl_posyandu', $jadwal->tgl_posyandu->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('tgl_posyandu')" class="mt-2" />
                    </div>

                    <div>
                        <span class="block font-medium text-sm text-gray-700">Sasaran</span>
                        @foreach (['balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                        <label class="flex items-center gap-2 mt-2 text-sm">
                            <input type="checkbox" name="sasaran_posyandu[]" value="{{ $nilai }}"
                                class="rounded border-gray-300 text-indigo-600"
                                @checked(in_array($nilai, old('sasaran_posyandu', $jadwal->sasaran_posyandu)))>
                            {{ $label }}
                        </label>
                        @endforeach
                        <x-input-error :messages="$errors->get('sasaran_posyandu')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan perubahan</x-primary-button>
                        <a href="{{ route('jadwal.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>