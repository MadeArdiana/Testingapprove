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

        $validated = $request->validate([
            'barcode' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $barcodePath = $request->file('barcode')->store('barcode', 'public');

        $pengajuan->update([
            'status' => Pengajuan::STATUS_APPROVED,
            'approved_direksi_at' => now(),
            'direktur_id' => auth()->id(),
            'direktur_barcode' => $barcodePath,
        ]);

        return redirect()->back()->with('success', 'Pengajuan disetujui oleh direktur (final).');
    }
}
