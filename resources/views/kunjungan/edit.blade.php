<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Pemeriksaan Dasar</h2>
    </x-slot>

    @php
    $p = $kunjungan->pengunjung;
    $kat = $p->kategori;
    @endphp

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                <p class="text-sm text-gray-600">
                    NIK {{ $p->nik }} ·
                    {{ ucfirst(str_replace('_', ' ', $kat)) }} ·
                    {{ $p->tanggal_lahir->age }} tahun
                </p>
            </div>

            @if ($kunjungan->status_tahap === 'selesai')
            <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                Kunjungan ini sudah selesai diperiksa petugas. Kalau berat, tinggi, atau tensi diubah, kunjungan
                kembali ke antrian petugas untuk diperiksa ulang, dan keluar dari laporan draft sampai selesai lagi.
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('kunjungan.update', $kunjungan) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="no_jadwal" value="Jadwal posyandu" />
                        <select id="no_jadwal" name="no_jadwal" required
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach ($jadwal as $j)
                            <option value="{{ $j->no_jadwal }}"
                                @selected($j->no_jadwal == old('no_jadwal', $kunjungan->no_jadwal))>
                                {{ $j->kode }} · {{ $j->tgl_posyandu->locale('id')->translatedFormat('d M Y') }}
                            </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('no_jadwal')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="berat_badan" value="Berat badan (kg)" />
                        <x-text-input id="berat_badan" name="berat_badan" type="number" step="0.1"
                            class="mt-1 block w-full" :value="old('berat_badan', $kunjungan->berat_badan)" required />
                        <x-input-error :messages="$errors->get('berat_badan')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tinggi_badan" value="Tinggi badan (cm)" />
                        <x-text-input id="tinggi_badan" name="tinggi_badan" type="number" step="0.1"
                            class="mt-1 block w-full" :value="old('tinggi_badan', $kunjungan->tinggi_badan)" required />
                        <x-input-error :messages="$errors->get('tinggi_badan')" class="mt-2" />
                    </div>

                    @if ($kat !== 'balita')
                    <div>
                        <x-input-label for="tensi" value="Tensi (mmHg), contoh 130/85" />
                        <x-text-input id="tensi" name="tensi" type="text" class="mt-1 block w-full"
                            :value="old('tensi', $kunjungan->tensi)" placeholder="120/80" required />
                        <x-input-error :messages="$errors->get('tensi')" class="mt-2" />
                    </div>
                    @endif

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan perubahan</x-primary-button>
                        <a href="{{ route('riwayat.show', $kunjungan) }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>