<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\PromoCode;
use App\Repositories\CartRepository;
use App\Services\CartService;
use App\Http\Requests\Client\StoreCartRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    protected $cartRepo;
    protected $cartService;

    public function __construct(CartRepository $cartRepo, CartService $cartService)
    {
        $this->cartRepo = $cartRepo;
        $this->cartService = $cartService;
    }
    public function index()
    {
        $cartItems = $this->cartRepo->getByUserId(auth()->id());
        
        $subtotal = $cartItems->sum(function($item) {
            return $item->servicePlan->price_in_idr;
        });

        $discount = 0;
        $promoCode = null;
        $promoCodeId = session('applied_promo_code_id');

        if ($promoCodeId) {
            $promoCode = PromoCode::find($promoCodeId);
            if ($promoCode && $promoCode->isValid($cartItems)) {
                $discountableAmount = $subtotal;
                if ($promoCode->service_id) {
                    $discountableAmount = $cartItems->filter(function($item) use ($promoCode) {
                        return $item->servicePlan->service_id == $promoCode->service_id;
                    })->sum(function($item) {
                        return $item->servicePlan->price_in_idr;
                    });
                }

                if ($promoCode->discount_amount) {
                    $discount = min($promoCode->discount_amount, $discountableAmount);
                } elseif ($promoCode->discount_percent) {
                    $discount = $discountableAmount * ($promoCode->discount_percent / 100);
                }
            } else {
                // Invalid or expired, remove from session
                session()->forget('applied_promo_code_id');
                $promoCode = null;
            }
        }

        $taxableAmount = max(0, $subtotal - $discount);
        $ppn = $taxableAmount * 0.11;
        $total = $taxableAmount + $ppn;

        // Calculate missing required documents
        $requiredDocs = [];
        foreach ($cartItems as $item) {
            if ($item->service && $item->service->required_documents) {
                $requiredDocs = array_merge($requiredDocs, $item->service->required_documents);
            }
        }
        $requiredDocs = array_unique($requiredDocs);

        $missingDocs = [];
        $user = auth()->user();
        foreach ($requiredDocs as $doc) {
            $docLower = strtolower($doc);
            if ($docLower === 'ktp' && empty($user->nik)) {
                $missingDocs[] = 'ktp';
            } elseif ($docLower === 'nib' && empty($user->nib)) {
                $missingDocs[] = 'nib';
            } elseif ($docLower === 'npwp' && empty($user->npwp)) {
                $missingDocs[] = 'npwp';
            }
        }

        return view('client.cart', compact('cartItems', 'subtotal', 'ppn', 'total', 'discount', 'promoCode', 'missingDocs'));
    }

    public function store(StoreCartRequest $request)
    {
        try {
            $this->cartService->addToCart(auth()->user(), $request->service_id, $request->service_plan_id);
            return redirect()->route('client.cart.index')->with('success', __('Service added to cart!'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }
        
        $this->cartRepo->delete($cart);
        return redirect()->back()->with('success', 'Item removed from cart');
    }

    public function applyPromo(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
        ]);

        $hash = hash('sha256', strtoupper($request->promo_code));
        $promoCode = PromoCode::where('code_hash', $hash)->first();

        $cartItems = $this->cartRepo->getByUserId(auth()->id());

        if ($request->expectsJson()) {
            if (!$promoCode) {
                return response()->json(['valid' => false, 'message' => __('Invalid promo code.')]);
            }

            if (!$promoCode->isValid($cartItems)) {
                if ($promoCode->service_id) {
                    $hasService = $cartItems->contains(function($item) use ($promoCode) {
                        return $item->servicePlan->service_id == $promoCode->service_id;
                    });
                    if (!$hasService) {
                        return response()->json(['valid' => false, 'message' => __('This promo code is not applicable to the services in your cart.')]);
                    }
                }

                $now = now();
                if ($promoCode->start_date > $now) {
                    return response()->json(['valid' => false, 'message' => __('This promo code has not started yet.')]);
                }
                if ($promoCode->end_date < $now) {
                    return response()->json(['valid' => false, 'message' => __('This promo code has expired.')]);
                }
                if ($promoCode->max_uses !== null && $promoCode->uses >= $promoCode->max_uses) {
                    return response()->json(['valid' => false, 'message' => __('This promo code has reached its usage limit.')]);
                }
                return response()->json(['valid' => false, 'message' => __('This promo code is invalid.')]);
            }

            session(['applied_promo_code_id' => $promoCode->id]);

            return response()->json(['valid' => true, 'message' => __('Promo code applied successfully!')]);
        }

        if (!$promoCode) {
            return back()->with('error', __('Invalid promo code.'));
        }

        if (!$promoCode->isValid($cartItems)) {
            if ($promoCode->service_id) {
                $hasService = $cartItems->contains(function($item) use ($promoCode) {
                    return $item->servicePlan->service_id == $promoCode->service_id;
                });
                if (!$hasService) {
                    return back()->with('error', __('This promo code is not applicable to the services in your cart.'));
                }
            }

            $now = now();
            if ($promoCode->start_date > $now) {
                return back()->with('error', __('This promo code has not started yet.'));
            }
            if ($promoCode->end_date < $now) {
                return back()->with('error', __('This promo code has expired.'));
            }
            if ($promoCode->max_uses !== null && $promoCode->uses >= $promoCode->max_uses) {
                return back()->with('error', __('This promo code has reached its usage limit.'));
            }
            return back()->with('error', __('This promo code is invalid.'));
        }

        session(['applied_promo_code_id' => $promoCode->id]);

        return back()->with('success', __('Promo code applied successfully!'));
    }

    public function removePromo()
    {
        session()->forget('applied_promo_code_id');
        return back()->with('success', __('Promo code removed.'));
    }
}
