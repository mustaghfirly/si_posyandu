<x-portal-layout judul="Lihat Riwayat Pemeriksaan">
    <div class="space-y-4">
        <p class="text-sm text-gray-600">
            Untuk lansia, ibu hamil, dan orang tua balita. Data hanya bisa dilihat, tidak bisa diubah.
        </p>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <form method="POST" action="{{ route('portal.masuk') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="nik" value="NIK (untuk balita: NIK anak)" />
                    <x-text-input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16"
                        class="mt-1 block w-full" :value="old('nik')" required autofocus />
                    <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal lahir" />
                    <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date"
                        class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                </div>

                <x-primary-button class="w-full justify-center">Masuk</x-primary-button>
            </form>
        </div>

        <div class="bg-teal-50 border border-teal-100 rounded-xl p-4 text-sm">
            <p class="font-semibold text-gray-900">Belum bisa masuk?</p>
            <p class="text-gray-700 mt-1">
                Pastikan Anda sudah pernah diperiksa dan didaftarkan oleh kader. Hubungi kader posyandu bila data
                belum ditemukan atau tanggal lahir di data Anda keliru.
            </p>
        </div>
    </div>
</x-portal-layout>