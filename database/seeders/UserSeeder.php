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
            [
                'name' => 'Admin Utama',
                'username' => 'admin',
                'nik' => '3273012312340001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200000001',
                'nip' => 'ADM.0001',
                'jabatan' => 'Admin Sistem',
                'departemen' => 'IT',
            ]
        );

        User::updateOrCreate(
            ['email' => 'direktur@approve.test'],
            [
                'name' => 'Direktur',
                'username' => 'direktur',
                'nik' => '3273012312340002',
                'password' => Hash::make('password'),
                'role' => 'direktur',
                'phone' => '081200000002',
                'nip' => 'DIR.0001',
                'jabatan' => 'Direktur',
                'departemen' => 'Manajemen',
            ]
        );

        User::updateOrCreate(
            ['email' => 'atasan@approve.test'],
            [
                'name' => 'Atasan',
                'username' => 'atasan',
                'nik' => '3273012312340003',
                'password' => Hash::make('password'),
                'role' => 'atasan',
                'phone' => '081200000003',
                'nip' => 'ATS.0001',
                'jabatan' => 'Manager',
                'departemen' => 'Operasional',
            ]
        );

        User::updateOrCreate(
            ['email' => 'atasan2@approve.test'],
            [
                'name' => 'Atasan Dua',
                'username' => 'atasan.dua',
                'nik' => '3273012312340004',
                'password' => Hash::make('password'),
                'role' => 'atasan',
                'phone' => '081200000004',
                'nip' => 'ATS.0002',
                'jabatan' => 'Manager Senior',
                'departemen' => 'Operasional',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@approve.test'],
            [
                'name' => 'User Biasa',
                'username' => 'user.umum',
                'nik' => '3273012312340005',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081200000005',
                'nip' => 'USR.0001',
                'jabatan' => 'Staf Keuangan',
                'departemen' => 'Keuangan',
            ]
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
