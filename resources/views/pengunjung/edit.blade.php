<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Data Pengunjung</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pengunjung.update', $pengunjung) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nik" value="NIK" />
                        <x-text-input id="nik" type="text" class="mt-1 block w-full bg-gray-100 text-gray-500"
                            :value="$pengunjung->nik" disabled />
                        <p class="text-xs text-gray-500 mt-1">
                            NIK tidak bisa diubah. Kalau NIK salah, daftarkan ulang sebagai pengunjung baru.
                        </p>
                    </div>

                    <div>
                        <x-input-label for="nama" value="Nama lengkap" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                            :value="old('nama', $pengunjung->nama)" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tanggal_lahir" value="Tanggal lahir" />
                        <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full"
                            :value="old('tanggal_lahir', $pengunjung->tanggal_lahir->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="kategori" value="Kelompok sasaran" />
                        @if ($punyaKunjungan)
                        <x-text-input id="kategori" type="text" class="mt-1 block w-full bg-gray-100 text-gray-500"
                            :value="ucfirst(str_replace('_', ' ', $pengunjung->kategori))" disabled />
                        <p class="text-xs text-gray-500 mt-1">
                            Kelompok dikunci karena pengunjung ini sudah punya kunjungan.
                        </p>
                        @else
                        <select id="kategori" name="kategori" required
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach (['balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('kategori', $pengunjung->kategori) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                        @endif
                    </div>

                    <div>
                        <x-input-label for="nama_wali" value="Nama orang tua / wali (wajib untuk balita)" />
                        <x-text-input id="nama_wali" name="nama_wali" type="text" class="mt-1 block w-full"
                            :value="old('nama_wali', $pengunjung->nama_wali)" />
                        <x-input-error :messages="$errors->get('nama_wali')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="no_whatsapp" value="Nomor WhatsApp (opsional)" />
                        <x-text-input id="no_whatsapp" name="no_whatsapp" type="text" inputmode="tel" class="mt-1 block w-full"
                            :value="old('no_whatsapp', $pengunjung->no_whatsapp)" />
                        <x-input-error :messages="$errors->get('no_whatsapp')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan perubahan</x-primary-button>
                        <a href="{{ route('pengunjung.index', ['q' => $pengunjung->nik]) }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>