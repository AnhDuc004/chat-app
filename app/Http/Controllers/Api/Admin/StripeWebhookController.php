<?php

namespace App\Http\Controllers\Api\Admin;

use App\Application\Services\StripePaymentServiceInterface;
use Illuminate\Http\Request;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;

class StripeWebhookController
{

    public function __construct(private StripePaymentServiceInterface $stripePaymentService) {}

    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['message' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            try {
                $this->stripePaymentService->handlePaymentSuccess($event->data->object->toArray());
            } catch (\Throwable $e) {
                // Log::error('Payment success handler failed: ' . $e->getMessage());
                $this->stripePaymentService->handlePaymentFailed($event->data->object->toArray());
            }
        }

        return response()->json(['status' => 'received']);
    }

    public function createPaymentIntent(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'promotion_code' => 'nullable|string|exists:promotions,code',
        ]);

        $result = $this->stripePaymentService->createPaymentIntent($validated);

        return response()->json(['data' => $result]);
    }
}
