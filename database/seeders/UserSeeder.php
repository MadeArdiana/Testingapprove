<?php

namespace Database\Seeders;

use App\Models\App;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@approve.test'],
            ['name' => 'Admin Utama', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'direktur@approve.test'],
            ['name' => 'Direktur', 'password' => Hash::make('password'), 'role' => 'direktur']
        );

        User::updateOrCreate(
            ['email' => 'atasan@approve.test'],
            ['name' => 'Atasan', 'password' => Hash::make('password'), 'role' => 'atasan']
        );

        User::updateOrCreate(
            ['email' => 'atasan2@approve.test'],
            ['name' => 'Atasan Dua', 'password' => Hash::make('password'), 'role' => 'atasan']
        );

        User::updateOrCreate(
            ['email' => 'user@approve.test'],
            ['name' => 'User Biasa', 'password' => Hash::make('password'), 'role' => 'user']
        );

        $apps = [
            'Accounting' => ['Laporan Keuangan', 'Jurnal Umum', 'Buku Besar'],
            'HRIS' => ['Data Karyawan', 'Penggajian', 'Cuti'],
            'Digital Signature' => ['Tanda Tangan Dokumen', 'Arsip Surat'],
        ];

        foreach ($apps as $appName => $subNames) {
            $app = App::updateOrCreate(
                ['name' => $appName],
                ['description' => "Aplikasi $appName untuk kebutuhan operasional."]
            );

            foreach (array_values($subNames) as $subName) {
                $app->subApps()->updateOrCreate(['name' => $subName]);
            }
        }
    }
}
