<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\SubApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index(): JsonResponse
    {
        $apps = App::with('subApps')->orderBy('name')->get();

        return response()->json([
            'apps' => $apps->map(fn (App $app) => [
                'id' => $app->id,
                'name' => $app->name,
                'description' => $app->description,
                'sub_apps' => $app->subApps->map(fn (SubApp $s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ])->values(),
            ])->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $app = App::create($data);
        $app->load('subApps');

        return response()->json([
            'message' => 'Aplikasi berhasil ditambahkan.',
            'app' => $app,
        ], 201);
    }

    public function update(Request $request, App $app): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $app->update($data);

        return response()->json(['message' => 'Aplikasi berhasil diperbarui.']);
    }

    public function destroy(App $app): JsonResponse
    {
        $app->delete();

        return response()->json(['message' => 'Aplikasi beserta sub-aplikasinya dihapus.']);
    }

    public function storeSubApp(Request $request, App $app): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $subApp = $app->subApps()->create($data);

        return response()->json([
            'message' => 'Sub-aplikasi berhasil ditambahkan.',
            'sub_app' => $subApp,
        ], 201);
    }

    public function destroySubApp(SubApp $subApp): JsonResponse
    {
        $subApp->delete();

        return response()->json(['message' => 'Sub-aplikasi dihapus.']);
    }
}
