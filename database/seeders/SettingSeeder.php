<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'kop.instansi' => 'PT Contoh Korporasi Nusantara',
            'kop.alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
            'kop.telepon' => '(021) 555-0123',
            'kop.email' => 'sekretariat@contoh.id',
            'kop.website' => 'www.contoh.id',
            'kop.kota' => 'Jakarta',
            'kop.logo' => null,
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
