<?php

namespace App\Http\Controllers\Api\Direktur;

use App\Http\Controllers\Api\Concerns\SerializesPengajuan;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    use SerializesPengajuan;

    public function index(): JsonResponse
    {
        $pengajuans = Pengajuan::where('status', Pengajuan::STATUS_AWAITING)
            ->with(['user', 'atasan', 'subApps.app'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'pengajuans' => $pengajuans->map(fn (Pengajuan $p) => $this->pengajuanArray($p)),
        ]);
    }

    public function store(Request $request, Pengajuan $pengajuan): JsonResponse
    {
        abort_unless($pengajuan->status === Pengajuan::STATUS_AWAITING, 403);

        $action = $request->input('action');

        if ($action === 'reject') {
            $request->validate(['catatan' => ['nullable', 'string']]);
            $pengajuan->update([
                'status' => Pengajuan::STATUS_REJECTED,
                'catatan' => $request->input('catatan'),
            ]);

            return response()->json(['message' => 'Pengajuan ditolak.']);
        }

        $request->validate([
            'barcode' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $barcodePath = $request->file('barcode')->store('barcode', 'public');

        $pengajuan->update([
            'status' => Pengajuan::STATUS_APPROVED,
            'approved_direksi_at' => now(),
            'direktur_id' => $request->user()->id,
            'direktur_barcode' => $barcodePath,
        ]);

        return response()->json(['message' => 'Pengajuan disetujui oleh direktur (final).']);
    }
}
