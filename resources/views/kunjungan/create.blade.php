<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pemeriksaan Dasar (Kader)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="font-semibold text-gray-900">{{ $pengunjung->nama }}</p>
                <p class="text-sm text-gray-600">
                    NIK {{ $pengunjung->nik }} ·
                    {{ ucfirst(str_replace('_', ' ', $pengunjung->kategori)) }} ·
                    {{ $pengunjung->tanggal_lahir->age }} tahun
                </p>
            </div>

            @if ($jadwal->isEmpty())
            <div class="rounded-md bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-800">
                Belum ada jadwal posyandu. Buat jadwal dulu di menu Jadwal.
            </div>
            @else
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('kunjungan.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="nik" value="{{ $pengunjung->nik }}">

                    <div>
                        <x-input-label for="no_jadwal" value="Jadwal posyandu" />
                        <select id="no_jadwal" name="no_jadwal" required
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach ($jadwal as $j)
                            <option value="{{ $j->no_jadwal }}"
                                @selected($j->no_jadwal == old('no_jadwal', $jadwalDefault?->no_jadwal))>
                                {{ $j->kode }} · {{ $j->tgl_posyandu->locale('id')->translatedFormat('d M Y') }}
                            </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('no_jadwal')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="berat_badan" value="Berat badan (kg)" />
                        <x-text-input id="berat_badan" name="berat_badan" type="number" step="0.1"
                            class="mt-1 block w-full" :value="old('berat_badan')" required />
                        <x-input-error :messages="$errors->get('berat_badan')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tinggi_badan" value="Tinggi badan (cm)" />
                        <x-text-input id="tinggi_badan" name="tinggi_badan" type="number" step="0.1"
                            class="mt-1 block w-full" :value="old('tinggi_badan')" required />
                        <x-input-error :messages="$errors->get('tinggi_badan')" class="mt-2" />
                    </div>

                    @if ($pengunjung->kategori !== 'balita')
                    <div>
                        <x-input-label for="tensi" value="Tensi (mmHg), contoh 130/85" />
                        <x-text-input id="tensi" name="tensi" type="text"
                            class="mt-1 block w-full" :value="old('tensi')" placeholder="120/80" required />
                        <x-input-error :messages="$errors->get('tensi')" class="mt-2" />
                    </div>
                    @endif

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan pemeriksaan dasar</x-primary-button>
                        <a href="{{ route('pengunjung.index', ['q' => $pengunjung->nik]) }}"
                            class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>