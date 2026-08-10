<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KopSuratController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'kop' => [
                'instansi' => Setting::get('kop.instansi', ''),
                'alamat' => Setting::get('kop.alamat', ''),
                'telepon' => Setting::get('kop.telepon', ''),
                'email' => Setting::get('kop.email', ''),
                'website' => Setting::get('kop.website', ''),
                'kota' => Setting::get('kop.kota', ''),
            ],
            'logo' => Setting::get('kop.logo'),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'instansi' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        foreach (['instansi', 'alamat', 'telepon', 'email', 'website', 'kota'] as $key) {
            Setting::set('kop.'.$key, $data[$key]);
        }

        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('kop.logo');
            $path = $request->file('logo')->store('kop', 'public');
            Setting::set('kop.logo', $path);

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        if ($request->boolean('hapus_logo') && Setting::get('kop.logo')) {
            $oldLogo = Setting::get('kop.logo');
            Storage::disk('public')->delete($oldLogo);
            Setting::set('kop.logo', '');
        }

        return response()->json([
            'message' => 'Kop surat berhasil disimpan.',
            'kop' => [
                'instansi' => Setting::get('kop.instansi', ''),
                'alamat' => Setting::get('kop.alamat', ''),
                'telepon' => Setting::get('kop.telepon', ''),
                'email' => Setting::get('kop.email', ''),
                'website' => Setting::get('kop.website', ''),
                'kota' => Setting::get('kop.kota', ''),
            ],
            'logo' => Setting::get('kop.logo'),
        ]);
    }
}
