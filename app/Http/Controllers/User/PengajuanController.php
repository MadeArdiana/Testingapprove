<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = auth()->user()->pengajuans()
            ->with('subApps.app', 'atasan')
            ->orderByDesc('created_at')
            ->get();

        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        $apps = App::with('subApps')->orderBy('name')->get();
        $atasanList = User::where('role', 'atasan')->orderBy('name')->get();

        return view('pengajuan.create', compact('apps', 'atasanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'atasan_ids' => ['required', 'array', 'min:1'],
            'atasan_ids.*' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'atasan')],
            'sub_app_ids' => ['required', 'array', 'min:1'],
            'sub_app_ids.*' => ['required', 'integer', Rule::exists('sub_apps', 'id')],
        ]);

        $pengajuan = Pengajuan::create([
            'user_id' => auth()->id(),
            'status' => Pengajuan::STATUS_PENDING,
        ]);

        $pengajuan->subApps()->attach($validated['sub_app_ids']);

        $pengajuan->atasan()->attach($validated['atasan_ids']);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan dikirim. Menunggu persetujuan '.count($validated['atasan_ids']).' atasan.');
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === auth()->id(), 403);

        $pengajuan->load('subApps.app', 'atasan');

        return view('pengajuan.show', compact('pengajuan'));
    }
}
