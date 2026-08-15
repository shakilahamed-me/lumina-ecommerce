<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request): RedirectResponse
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid or inactive coupon code.');
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return back()->with('error', 'This coupon has expired.');
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return back()->with('error', 'This coupon usage limit has been reached.');
        }

        session(['coupon' => $coupon->code]);
        return back()->with('success', 'Coupon applied successfully.');
    }

    public function remove(): RedirectResponse
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }
}
