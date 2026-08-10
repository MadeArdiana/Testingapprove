<?php

namespace App\Http\Controllers\Api\Atasan;

use App\Http\Controllers\Api\Concerns\SerializesPengajuan;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    use SerializesPengajuan;

    public function index(Request $request): JsonResponse
    {
        $pengajuans = Pengajuan::where('status', Pengajuan::STATUS_PENDING)
            ->whereHas('atasan', function ($q) use ($request) {
                $q->where('users.id', $request->user()->id)
                    ->where('pengajuan_atasan.approved_at', null);
            })
            ->with(['user', 'subApps.app', 'atasan'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'pengajuans' => $pengajuans->map(fn (Pengajuan $p) => $this->pengajuanArray($p)),
        ]);
    }

    public function store(Request $request, Pengajuan $pengajuan): JsonResponse
    {
        $pivot = $pengajuan->atasan()->whereKey($request->user()->id)->first()?->pivot;

        abort_unless($pivot, 403);
        abort_unless($pivot && $pivot->approved_at === null, 403);
        abort_unless($pengajuan->status === Pengajuan::STATUS_PENDING, 403);

        $action = $request->input('action');

        if ($action === 'reject') {
            $request->validate(['catatan' => ['nullable', 'string']]);

            $pengajuan->atasan()->updateExistingPivot($request->user()->id, ['rejected_at' => now()]);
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

        $pengajuan->atasan()->updateExistingPivot($request->user()->id, [
            'approved_at' => now(),
            'barcode' => $barcodePath,
        ]);

        if ($pengajuan->semuaAtasanSetuju()) {
            $pengajuan->update(['status' => Pengajuan::STATUS_AWAITING]);

            return response()->json(['message' => 'Semua atasan menyetujui. Menunggu persetujuan direktur.']);
        }

        return response()->json(['message' => 'Pengajuan Anda setujui. Menunggu persetujuan atasan lainnya.']);
    }
}
