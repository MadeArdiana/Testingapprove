<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\Pengajuan;

trait SerializesPengajuan
{
    protected function pengajuanArray(Pengajuan $pengajuan): array
    {
        $atasan = $pengajuan->atasan->map(fn ($a) => [
            'id' => $a->id,
            'name' => $a->name,
            'username' => $a->username,
            'email' => $a->email,
            'nip' => $a->nip,
            'jabatan' => $a->jabatan,
            'approved_at' => $a->pivot->approved_at?->toISOString(),
            'rejected_at' => $a->pivot->rejected_at?->toISOString(),
            'barcode' => $a->pivot->barcode,
        ]);

        return [
            'id' => $pengajuan->id,
            'status' => $pengajuan->status,
            'status_label' => $pengajuan->statusLabel(),
            'catatan' => $pengajuan->catatan,
            'created_at' => $pengajuan->created_at?->toISOString(),
            'approved_direksi_at' => $pengajuan->approved_direksi_at?->toISOString(),
            'direktur_barcode' => $pengajuan->direktur_barcode,
            'user' => $pengajuan->user ? $this->userBrief($pengajuan->user) : null,
            'direktur' => $pengajuan->direktur ? $this->userBrief($pengajuan->direktur) : null,
            'sub_apps' => $pengajuan->subApps
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'app' => $s->app ? ['id' => $s->app->id, 'name' => $s->app->name] : null,
                ])
                ->values(),
            'atasan' => $atasan->values(),
        ];
    }

    protected function userBrief($user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'nik' => $user->nik,
            'nip' => $user->nip,
            'jabatan' => $user->jabatan,
            'departemen' => $user->departemen,
            'phone' => $user->phone,
            'role' => $user->role,
        ];
    }
}
