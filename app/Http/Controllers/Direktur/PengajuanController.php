<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::where('status', Pengajuan::STATUS_AWAITING)
            ->with(['user', 'atasan', 'subApps.app'])
            ->orderByDesc('created_at')
            ->get();

        return view('persetujuan.direktur.index', compact('pengajuans'));
    }

    public function store(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === Pengajuan::STATUS_AWAITING, 403);

        $action = $request->input('action');

        if ($action === 'reject') {
            $request->validate(['catatan' => ['nullable', 'string']]);
            $pengajuan->update([
                'status' => Pengajuan::STATUS_REJECTED,
                'catatan' => $request->input('catatan'),
            ]);

            return redirect()->back()->with('success', 'Pengajuan ditolak.');
        }

        $pengajuan->update([
            'status' => Pengajuan::STATUS_APPROVED,
            'approved_direksi_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan disetujui oleh direktur (final).');
    }
}
