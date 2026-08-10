<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\Concerns\SerializesPengajuan;
use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Pengajuan;
use App\Models\Setting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    use SerializesPengajuan;

    public function index(Request $request): JsonResponse
    {
        $pengajuans = $request->user()->pengajuans()
            ->with(['subApps.app', 'atasan'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'pengajuans' => $pengajuans->map(fn (Pengajuan $p) => $this->pengajuanArray($p->load('user'))),
        ]);
    }

    public function options(Request $request): JsonResponse
    {
        $apps = App::with('subApps')->orderBy('name')->get();
        $atasanList = User::where('role', 'atasan')->orderBy('name')->get();

        return response()->json([
            'apps' => $apps->map(fn (App $app) => [
                'id' => $app->id,
                'name' => $app->name,
                'description' => $app->description,
                'sub_apps' => $app->subApps->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ])->values(),
            ])->values(),
            'atasan_list' => $atasanList->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
            ])->values(),
            'profile_incomplete' => $this->profileIncomplete($request->user()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if ($this->profileIncomplete($request->user())) {
            return response()->json([
                'message' => 'Lengkapi profil dahulu (username, NIK, NIP, jabatan, departemen, dan no. HP) sebelum membuat pengajuan.',
            ], 422);
        }

        $validated = $request->validate([
            'atasan_ids' => ['required', 'array', 'min:1'],
            'atasan_ids.*' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'atasan')],
            'sub_app_ids' => ['required', 'array', 'min:1'],
            'sub_app_ids.*' => ['required', 'integer', Rule::exists('sub_apps', 'id')],
        ]);

        $pengajuan = Pengajuan::create([
            'user_id' => $request->user()->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);

        $pengajuan->subApps()->attach($validated['sub_app_ids']);
        $pengajuan->atasan()->attach($validated['atasan_ids']);

        $pengajuan->load(['subApps.app', 'atasan', 'user']);

        return response()->json([
            'message' => 'Pengajuan dikirim. Menunggu persetujuan '.count($validated['atasan_ids']).' atasan.',
            'pengajuan' => $this->pengajuanArray($pengajuan),
        ], 201);
    }

    public function show(Request $request, Pengajuan $pengajuan): JsonResponse
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);

        $pengajuan->load(['subApps.app', 'atasan', 'user']);

        return response()->json([
            'pengajuan' => $this->pengajuanArray($pengajuan),
        ]);
    }

    public function dokumen(Request $request, Pengajuan $pengajuan)
    {
        abort_unless(
            $pengajuan->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );
        abort_unless($pengajuan->status === Pengajuan::STATUS_APPROVED, 403);

        $pengajuan->load(['user', 'direktur', 'atasan', 'subApps']);

        $subSelected = $pengajuan->subApps->pluck('id')->all();
        $apps = App::with('subApps')->orderBy('name')->get();

        $logo = Setting::get('kop.logo');
        $logoData = null;
        if ($logo && Storage::disk('public')->exists($logo)) {
            $logoData = 'data:image/'.pathinfo($logo, PATHINFO_EXTENSION).';base64,'.
                base64_encode(Storage::disk('public')->get($logo));
        }

        $kop = [
            'instansi' => Setting::get('kop.instansi', ''),
            'alamat' => Setting::get('kop.alamat', ''),
            'telepon' => Setting::get('kop.telepon', ''),
            'email' => Setting::get('kop.email', ''),
            'website' => Setting::get('kop.website', ''),
            'kota' => Setting::get('kop.kota', ''),
        ];

        $atasanBarcodes = collect();
        foreach ($pengajuan->atasan as $atasan) {
            if ($atasan->pivot->approved_at && $atasan->pivot->barcode) {
                $path = $atasan->pivot->barcode;
                if (Storage::disk('public')->exists($path)) {
                    $atasanBarcodes->put($atasan->pivot->barcode, 'data:image/'.
                        pathinfo($path, PATHINFO_EXTENSION).';base64,'.base64_encode(Storage::disk('public')->get($path)));
                }
            }
        }

        $direkturBarcode = null;
        if ($pengajuan->direktur_barcode && Storage::disk('public')->exists($pengajuan->direktur_barcode)) {
            $path = $pengajuan->direktur_barcode;
            $direkturBarcode = 'data:image/'.pathinfo($path, PATHINFO_EXTENSION).';base64,'.
                base64_encode(Storage::disk('public')->get($path));
        }

        $filename = 'Dokumen-Pengajuan-'.$pengajuan->id.'.pdf';

        $pdf = Pdf::loadView('dokumen.cetak', compact(
            'pengajuan',
            'apps',
            'subSelected',
            'kop',
            'logoData',
            'atasanBarcodes',
            'direkturBarcode'
        ))
            ->setOption('enableFontSubsetting', true)
            ->setPaper('a4', 'portrait');

        return $pdf->stream($filename);
    }

    protected function profileIncomplete(User $user): bool
    {
        $requiredProfile = ['username', 'nik', 'nip', 'jabatan', 'departemen', 'phone'];

        return collect($requiredProfile)->contains(fn (string $field) => blank($user->{$field}));
    }
}
