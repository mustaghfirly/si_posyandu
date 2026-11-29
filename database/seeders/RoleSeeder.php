<?php

namespace Database\Seeders;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['kader', 'petugas_kesehatan', 'puskesmas'] as $nama) {
            Role::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
        }

        $kader = User::firstOrCreate(
            ['email' => 'kader@posyandu.test'],
            ['name' => 'Kader Contoh', 'password' => Hash::make('password')]
        );
        $kader->assignRole('kader');
        Petugas::firstOrCreate(
            ['kode_petugas' => 'KDR-001'],
            ['user_id' => $kader->id, 'nama' => 'Kader Contoh', 'jabatan' => 'kader']
        );

        $nakes = User::firstOrCreate(
            ['email' => 'petugas@posyandu.test'],
            ['name' => 'Petugas Kesehatan Contoh', 'password' => Hash::make('password')]
        );
        $nakes->assignRole('petugas_kesehatan');
        Petugas::firstOrCreate(
            ['kode_petugas' => 'PTG-001'],
            ['user_id' => $nakes->id, 'nama' => 'Petugas Kesehatan Contoh', 'jabatan' => 'petugas_kesehatan']
        );

        $pkm = User::firstOrCreate(
            ['email' => 'puskesmas@posyandu.test'],
            ['name' => 'Puskesmas Contoh', 'password' => Hash::make('password')]
        );
        $pkm->assignRole('puskesmas');
    }
}
