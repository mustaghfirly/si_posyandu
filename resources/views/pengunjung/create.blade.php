<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pendaftaran Pengunjung Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pengunjung.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="nik" value="NIK (16 angka)" />
                        <x-text-input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16"
                            class="mt-1 block w-full" :value="old('nik', $nik)" required />
                        <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="nama" value="Nama lengkap" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                            :value="old('nama')" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tanggal_lahir" value="Tanggal lahir" />
                        <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date"
                            class="mt-1 block w-full" :value="old('tanggal_lahir')" required />
                        <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="kategori" value="Kelompok sasaran" />
                        <select id="kategori" name="kategori" required
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Pilih kelompok</option>
                            @foreach (['balita' => 'Balita', 'ibu_hamil' => 'Ibu hamil', 'lansia' => 'Lansia'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('kategori')===$nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="nama_wali" value="Nama orang tua / wali (wajib untuk balita)" />
                        <x-text-input id="nama_wali" name="nama_wali" type="text" class="mt-1 block w-full"
                            :value="old('nama_wali')" />
                        <x-input-error :messages="$errors->get('nama_wali')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="no_whatsapp" value="Nomor WhatsApp (opsional)" />
                        <x-text-input id="no_whatsapp" name="no_whatsapp" type="text" inputmode="tel"
                            class="mt-1 block w-full" :value="old('no_whatsapp')" />
                        <x-input-error :messages="$errors->get('no_whatsapp')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan pengunjung</x-primary-button>
                        <a href="{{ route('pengunjung.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>