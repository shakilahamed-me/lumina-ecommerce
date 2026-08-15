<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripeCallbackController extends Controller
{
    public function success(Request $request): RedirectResponse
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('home')->with('error', 'Invalid session.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::retrieve($sessionId);
            $orderNumber = $session->metadata->order_number;

            $order = Order::where('order_number', $orderNumber)->firstOrFail();

            if ($session->payment_status === 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total,
                    'payment_method' => 'stripe',
                    'transaction_id' => $session->payment_intent,
                    'status' => 'completed',
                ]);

                return redirect()->route('shop.orders.success')
                    ->with('order', [
                        'orderNumber' => $order->order_number,
                        'total' => (float) $order->total,
                        'paymentLabel' => 'Stripe',
                    ]);
            }

            return redirect()->route('shop.payments.failed', ['order' => $orderNumber]);

        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Payment verification failed.');
        }
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('shop.cart')->with('error', 'Payment was cancelled.');
    }
}
