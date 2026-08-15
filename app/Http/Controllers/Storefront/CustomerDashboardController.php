<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerDashboardController extends Controller
{
    /**
     * Display the customer dashboard.
     */
    public function index(Request $request): Response
    {
        $orders = $request->user()
            ->orders()
            ->with(['items'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'total' => $order->total,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'placed_at' => $order->created_at->format('M d, Y h:i A'),
                'item_count' => $order->items->sum('quantity'),
            ]);

        return Inertia::render('shop/Customer/Dashboard', [
            'orders' => $orders,
        ]);
    }
}
