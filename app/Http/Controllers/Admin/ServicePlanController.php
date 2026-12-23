<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServicePlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServicePlanController extends Controller
{
    public function index(Service $service)
    {
        $plans = $service->plans()->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.services.plans', compact('service', 'plans'));
    }

    public function store(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:0',
            'currency' => 'nullable|string|in:IDR,USD',
            'features' => 'nullable|string',
        ]);

        $features = $request->features ? array_filter(array_map('trim', explode("\n", $request->features))) : null;

        $service->plans()->create([
            'id' => Str::uuid(),
            'name' => $request->name,
            'price' => $request->price,
            'duration_months' => $request->duration_months,
            'currency' => $request->currency ?? 'IDR',
            'features' => $features ? array_values($features) : null,
        ]);

        return back()->with('success', __('Plan created successfully.'));
    }

    public function update(Request $request, ServicePlan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:0',
            'currency' => 'nullable|string|in:IDR,USD',
            'features' => 'nullable|string',
        ]);

        $features = $request->features ? array_filter(array_map('trim', explode("\n", $request->features))) : null;

        $plan->update([
            'name' => $request->name,
            'price' => $request->price,
            'duration_months' => $request->duration_months,
            'currency' => $request->currency ?? 'IDR',
            'features' => $features ? array_values($features) : null,
        ]);

        return back()->with('success', __('Plan updated successfully.'));
    }

    public function destroy(ServicePlan $plan)
    {
        $plan->delete();
        return back()->with('success', __('Plan deleted successfully.'));
    }
}
