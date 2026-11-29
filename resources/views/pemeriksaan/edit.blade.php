<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pemeriksaan Lanjutan (Petugas)</h2>
    </x-slot>

    @php
    $p = $kunjungan->pengunjung;
    $kat = $p->kategori;
    $lansia = $kunjungan->lansia;
    $balita = $kunjungan->balita;
    $bumil = $kunjungan->bumil;
    $opsiGizi = ['Gizi buruk', 'Gizi kurang', 'Gizi baik', 'Berisiko gizi lebih', 'Gizi lebih', 'Obesitas'];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3"
            x-data="{ gula: Number(@js(old('gula_darah', $lansia?->gula_darah))) || 0, batas: {{ $batasGula }} }">

            <div class="lg:col-span-2 space-y-6">

                {{-- Data dasar dari kader --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                            <p class="text-sm text-gray-600">
                                NIK {{ $p->nik }} · {{ ucfirst(str_replace('_', ' ', $kat)) }} · {{ $p->tanggal_lahir->age }} tahun
                            </p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Data dasar dari kader</span>
                    </div>
                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Berat badan</dt>
                            <dd class="font-medium">{{ $kunjungan->berat_badan }} kg</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Tinggi badan</dt>
                            <dd class="font-medium">{{ $kunjungan->tinggi_badan }} cm</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Tensi</dt>
                            <dd class="font-medium {{ $tensiTinggi ? 'text-amber-700' : '' }}">{{ $kunjungan->tensi ?? '-' }}</dd>
                        </div>
                        @if ($kat === 'lansia')
                        <div>
                            <dt class="text-gray-500">IMT (otomatis)</dt>
                            <dd class="font-medium">{{ $imt ?? '-' }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Peringatan tensi (langsung terlihat karena tensi sudah diisi kader) --}}
                @if ($tensiTinggi)
                <div class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                    <p class="font-semibold">Peringatan ambang batas: tensi</p>
                    <p>
                        Tensi {{ $kunjungan->tensi }} mencapai batas ({{ $batasSistole }}/{{ $batasDiastole }}).
                        Berikan rekomendasi atau centang rujukan.
                    </p>
                </div>
                @endif

                {{-- Peringatan gula darah (muncul saat mengetik) --}}
                @if ($kat === 'lansia')
                <div x-show="gula > batas" style="display: none;"
                    class="rounded-md bg-amber-50 border border-amber-300 p-4 text-sm text-amber-900">
                    <p class="font-semibold">Peringatan ambang batas: gula darah</p>
                    <p>Gula darah melebihi {{ $batasGula }} mg/dL. Berikan rekomendasi atau centang rujukan.</p>
                </div>
                @endif

                {{-- Form --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <form method="POST" action="{{ route('pemeriksaan.update', $kunjungan) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <h3 class="font-semibold text-gray-900">Hasil pemeriksaan lanjutan</h3>

                        @if ($kat === 'balita')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="status_gizi" value="Status gizi" />
                                <select id="status_gizi" name="status_gizi" required
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Pilih status gizi</option>
                                    @foreach ($opsiGizi as $g)
                                    <option value="{{ $g }}" @selected(old('status_gizi', $balita?->status_gizi) === $g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status_gizi')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="imunisasi" value="Imunisasi terakhir" />
                                <x-text-input id="imunisasi" name="imunisasi" type="text" class="mt-1 block w-full"
                                    :value="old('imunisasi', $balita?->imunisasi)" />
                                <x-input-error :messages="$errors->get('imunisasi')" class="mt-2" />
                            </div>
                        </div>
                        @endif

                        @if ($kat === 'ibu_hamil')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="usia_kehamilan" value="Usia kehamilan (minggu)" />
                                <x-text-input id="usia_kehamilan" name="usia_kehamilan" type="number" class="mt-1 block w-full"
                                    :value="old('usia_kehamilan', $bumil?->usia_kehamilan)" required />
                                <x-input-error :messages="$errors->get('usia_kehamilan')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="lila" value="LILA (cm)" />
                                <x-text-input id="lila" name="lila" type="number" step="0.1" class="mt-1 block w-full"
                                    :value="old('lila', $bumil?->lila)" required />
                                <x-input-error :messages="$errors->get('lila')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="hasil_pemeriksaan" value="Hasil pemeriksaan kehamilan" />
                            <textarea id="hasil_pemeriksaan" name="hasil_pemeriksaan" rows="3" required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('hasil_pemeriksaan', $bumil?->hasil_pemeriksaan) }}</textarea>
                            <x-input-error :messages="$errors->get('hasil_pemeriksaan')" class="mt-2" />
                        </div>
                        @endif

                        @if ($kat === 'lansia')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="gula_darah" value="Gula darah (mg/dL)" />
                                <x-text-input id="gula_darah" name="gula_darah" type="number" class="mt-1 block w-full"
                                    :value="old('gula_darah', $lansia?->gula_darah)" required
                                    x-on:input="gula = Number($event.target.value) || 0"
                                    x-bind:class="gula > batas ? 'border-amber-500 bg-amber-50' : ''" />
                                <x-input-error :messages="$errors->get('gula_darah')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="kolesterol" value="Kolesterol (mg/dL)" />
                                <x-text-input id="kolesterol" name="kolesterol" type="number" class="mt-1 block w-full"
                                    :value="old('kolesterol', $lansia?->kolesterol)" />
                                <x-input-error :messages="$errors->get('kolesterol')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="tes_mental" value="Tes mental emosional" />
                                <x-text-input id="tes_mental" name="tes_mental" type="text" class="mt-1 block w-full"
                                    :value="old('tes_mental', $lansia?->tes_mental)" />
                                <x-input-error :messages="$errors->get('tes_mental')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="hasil_screening" value="Hasil screening" />
                                <x-text-input id="hasil_screening" name="hasil_screening" type="text" class="mt-1 block w-full"
                                    :value="old('hasil_screening', $lansia?->hasil_screening)" />
                                <x-input-error :messages="$errors->get('hasil_screening')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="status_imunisasi" value="Status imunisasi" />
                            <x-text-input id="status_imunisasi" name="status_imunisasi" type="text" class="mt-1 block w-full"
                                :value="old('status_imunisasi', $lansia?->status_imunisasi)" />
                            <x-input-error :messages="$errors->get('status_imunisasi')" class="mt-2" />
                        </div>
                        @endif

                        {{-- Bagian yang sama untuk semua kelompok --}}
                        <div>
                            <x-input-label for="keterangan" value="Rekomendasi / keterangan petugas" />
                            <textarea id="keterangan" name="keterangan" rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('keterangan', $kunjungan->keterangan) }}</textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="status_rujukan" value="1"
                                    class="rounded border-gray-300 text-indigo-600"
                                    @checked($errors->any() ? old('status_rujukan') : $kunjungan->status_rujukan)>
                                Beri rujukan
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="status_pmt" value="1"
                                    class="rounded border-gray-300 text-indigo-600"
                                    @checked($errors->any() ? old('status_pmt') : $kunjungan->status_pmt)>
                                PMT sudah diberikan
                            </label>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Simpan pemeriksaan</x-primary-button>
                            <a href="{{ route('pemeriksaan.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Riwayat singkat --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 self-start">
                <h3 class="font-semibold text-gray-900 mb-3">Riwayat singkat</h3>
                @forelse ($riwayat as $r)
                <div class="border-b py-2 text-sm">
                    <p class="font-medium">{{ $r->tanggal->locale('id')->translatedFormat('d M Y') }}</p>
                    <p class="text-gray-600">
                        @if ($kat === 'lansia')
                        Tensi {{ $r->tensi ?? '-' }} · Gula darah {{ $r->lansia?->gula_darah ?? '-' }}
                        @elseif ($kat === 'balita')
                        Berat {{ $r->berat_badan }} kg · Tinggi {{ $r->tinggi_badan }} cm · {{ $r->balita?->status_gizi ?? '-' }}
                        @else
                        {{ $r->bumil?->usia_kehamilan ?? '-' }} minggu · LILA {{ $r->bumil?->lila ?? '-' }} cm · Tensi {{ $r->tensi ?? '-' }}
                        @endif
                    </p>
                </div>
                @empty
                <p class="text-sm text-gray-500">Belum ada riwayat sebelumnya.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>