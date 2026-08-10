<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\SubApp;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        $apps = App::with('subApps')->orderBy('name')->get();

        return view('apps.index', compact('apps'));
    }

    public function create()
    {
        return view('apps.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        App::create($data);

        return redirect()->route('admin.apps.index')->with('success', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(App $app)
    {
        $app->load('subApps');

        return view('apps.edit', compact('app'));
    }

    public function update(Request $request, App $app)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $app->update($data);

        return redirect()->route('admin.apps.index')->with('success', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(App $app)
    {
        $app->delete();

        return redirect()->route('admin.apps.index')->with('success', 'Aplikasi beserta sub-aplikasinya dihapus.');
    }

    public function storeSubApp(Request $request, App $app)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $app->subApps()->create($data);

        return back()->with('success', 'Sub-aplikasi berhasil ditambahkan.');
    }

    public function destroySubApp(SubApp $subApp)
    {
        $subApp->delete();

        return back()->with('success', 'Sub-aplikasi dihapus.');
    }
}
