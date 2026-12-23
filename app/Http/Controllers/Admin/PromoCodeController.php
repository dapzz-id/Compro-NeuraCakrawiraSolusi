<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromoCodeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = PromoCode::with('service')
                ->when($term, function ($query) use ($term) {
                    $query->whereHas('service', fn($sq) => $sq->where('name', 'like', "%{$term}%"))
                          ->orWhere('discount_amount', 'like', "%{$term}%")
                          ->orWhere('discount_percent', 'like', "%{$term}%");
                })
                ->limit(8)
                ->get()
                ->map(fn($p) => [
                    'label' => $p->service->name ?? __('All Services'),
                    'sub'   => $p->discount_amount ? 'Rp ' . number_format($p->discount_amount, 0, ',', '.') : "{$p->discount_percent}%",
                    'value' => $p->service->name ?? '',
                ]);
            return response()->json($results);
        }

        $query = PromoCode::with('service')->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('service', fn($sq) => $sq->where('name', 'like', "%{$q}%"))
                    ->orWhere('discount_amount', 'like', "%{$q}%")
                    ->orWhere('discount_percent', 'like', "%{$q}%");
            });
        }
        $promoCodes = $query->paginate(10)->withQueryString();
        $services = \App\Models\Service::all();
        return view('admin.promo_codes.index', compact('promoCodes', 'services', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_uses' => 'nullable|integer|min:1',
            'service_id' => 'nullable|exists:services,id',
        ]);

        $hash = hash('sha256', strtoupper($request->code));
        if (PromoCode::where('code_hash', $hash)->exists()) {
            return back()->withErrors(['code' => __('Promo code already exists.')])->withInput();
        }

        PromoCode::create([
            'code' => strtoupper($request->code),
            'discount_amount' => $request->discount_amount,
            'discount_percent' => $request->discount_percent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'max_uses' => $request->max_uses,
            'service_id' => $request->service_id,
        ]);

        return back()->with('success', __('Promo code created successfully.'));
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_uses' => 'nullable|integer|min:1',
            'service_id' => 'nullable|exists:services,id',
        ]);

        $hash = hash('sha256', strtoupper($request->code));
        if (PromoCode::where('code_hash', $hash)->where('id', '!=', $promoCode->id)->exists()) {
            return back()->withErrors(['code' => __('Promo code already exists.')])->withInput();
        }

        $promoCode->update([
            'code' => strtoupper($request->code),
            'discount_amount' => $request->discount_amount,
            'discount_percent' => $request->discount_percent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'max_uses' => $request->max_uses,
            'service_id' => $request->service_id,
        ]);

        return back()->with('success', __('Promo code updated successfully.'));
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();
        return back()->with('success', __('Promo code deleted successfully.'));
    }
}
