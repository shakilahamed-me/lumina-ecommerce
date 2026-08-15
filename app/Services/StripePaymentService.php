<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripePaymentService
{
    public function initiate(Order $order): array
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'bdt',
                        'product_data' => [
                            'name' => 'Order #' . $order->order_number,
                        ],
                        'unit_amount' => (int) ($order->total * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('shop.payments.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('shop.payments.stripe.cancel'),
                'metadata' => [
                    'order_number' => $order->order_number,
                ],
            ]);

            return ['gateway_url' => $session->url];
        } catch (\Exception $e) {
            Log::error('Stripe Payment Initiation Failed: ' . $e->getMessage());
            return ['gateway_url' => null];
        }
    }
}
