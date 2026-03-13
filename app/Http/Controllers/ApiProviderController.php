<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiProviderController extends Controller
{
    public function index()
    {
        $providers = \App\Models\ApiProvider::latest()->get();
        return view('admin.settings.api', compact('providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string',
            'api_key' => 'nullable|string',
            'production_key' => 'nullable|string',
            'webhook_secret' => 'nullable|string',
            'mode' => 'required|in:development,production',
        ]);

        \App\Models\ApiProvider::create($request->all());

        return redirect()->route('settings.api.index')->with('success', 'Provider API berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string',
            'api_key' => 'nullable|string',
            'production_key' => 'nullable|string',
            'webhook_secret' => 'nullable|string',
            'mode' => 'required|in:development,production',
        ]);

        $provider = \App\Models\ApiProvider::findOrFail($id);
        $provider->update($request->all());

        return redirect()->route('settings.api.index')->with('success', 'Pengaturan API berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $provider = \App\Models\ApiProvider::findOrFail($id);
        $provider->delete();

        return redirect()->route('settings.api.index')->with('success', 'Provider API berhasil dihapus.');
    }
}
