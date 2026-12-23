<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = Service::query()
                ->when($term, fn($query) => $query->where('name', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%"))
                ->limit(8)
                ->get(['id', 'name', 'description'])
                ->map(fn($s) => [
                    'label' => $s->name,
                    'sub'   => Str::limit($s->description, 40),
                    'value' => $s->name,
                ]);
            return response()->json($results);
        }

        $query = Service::orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }
        $services = $query->paginate(10)->withQueryString();

        return view('admin.services.index', compact('services', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'features' => 'nullable|string',
            'required_documents' => 'nullable|array',
            'required_documents.*' => 'string|in:ktp,nib,npwp',
        ]);

        $features = $request->features ? array_filter(array_map('trim', explode("\n", $request->features))) : [];

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('services', 'public');
        }

        Service::create([
            'id' => Str::uuid(),
            'name' => $request->name,
            'description' => $request->description,
            'logo_path' => $logoPath,
            'features' => $features,
            'required_documents' => $request->required_documents ?? [],
        ]);

        return back()->with('success', __('Service created successfully.'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'features' => 'nullable|string',
            'required_documents' => 'nullable|array',
            'required_documents.*' => 'string|in:ktp,nib,npwp',
        ]);

        $features = $request->features ? array_filter(array_map('trim', explode("\n", $request->features))) : [];

        $logoPath = $service->logo_path;
        if ($request->hasFile('logo')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('services', 'public');
        }

        $service->update([
            'name' => $request->name,
            'description' => $request->description,
            'logo_path' => $logoPath,
            'features' => $features,
            'required_documents' => $request->required_documents ?? [],
        ]);

        return back()->with('success', __('Service updated successfully.'));
    }

    public function destroy(Service $service)
    {
        if ($service->logo_path) {
            Storage::disk('public')->delete($service->logo_path);
        }
        $service->delete();
        return back()->with('success', __('Service deleted successfully.'));
    }
}
