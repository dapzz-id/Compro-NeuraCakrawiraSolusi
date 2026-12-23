<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientLogoController extends Controller
{
    public function index()
    {
        $logos = \App\Models\ClientLogo::all();
        return view('admin.logos.index', compact('logos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|max:2048', // 2MB max
        ]);

        $path = $request->file('logo')->store('client_logos', 'public');

        \App\Models\ClientLogo::create([
            'name' => $request->name,
            'logo_path' => $path,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('Logo berhasil ditambahkan.'),
            ]);
        }

        return back()->with('success', 'Logo berhasil ditambahkan.');
    }

    public function destroy(\App\Models\ClientLogo $logo)
    {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($logo->logo_path);
        $logo->delete();

        return back()->with('success', 'Logo berhasil dihapus.');
    }
}
