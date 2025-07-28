<?php

namespace App\Infrastructure\Services;

use App\Application\Services\PromotionServiceInterface;
use App\Application\Services\StripePaymentServiceInterface;
use App\Domain\Entities\PromotionUsageEntity;
use App\Domain\Repositories\AppointmentRepositoryInterface;
use App\Domain\Repositories\InvoiceRepositoryInterface;
use App\Domain\Repositories\PromotionUsageInterface;
use App\Domain\Repositories\ProviderInvoiceRepositoryInterface;
use App\Helpers\DomainException;
use Illuminate\Support\Facades\Log;
use Stripe\Charge;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Checkout\Session;
use Stripe\Refund;

class StripePaymentService implements StripePaymentServiceInterface
{
    const ERR_NOT_FOUND = "Appointment not found";
    const ERR_ADD_PROMOTION_FAILED = "Add promotion failed";
    // const ERR_EXITS_PROMOTION_FAILED = "You have already used this coupon code.";


    public function __construct(
        private AppointmentRepositoryInterface $appointmentRepo,
        private InvoiceRepositoryInterface  $invoiceRepo,
        private ProviderInvoiceRepositoryInterface $providerInvoiceRepo,
        private PromotionServiceInterface $promotionService,
        private PromotionUsageInterface $promotionUsageRepo

    ) {}

    public function handlePaymentSuccess(array $data): void
    {
        if (!isset($data['metadata']['appointment_id'])) {
            throw new DomainException('Missing appointment_id', 400);
        }
        $appointmentId = $data['metadata']['appointment_id'];
        $transactionId = $data['payment_intent'] ?? null;

        $appointment = $this->appointmentRepo->find($appointmentId);
        if (!$appointment) {
            throw new DomainException(self::ERR_NOT_FOUND, 404);
        }
        $promotionId = isset($data['metadata']['promotion_id'])
            ? (int) $data['metadata']['promotion_id']
            : null;
        $discountAmount = $data['metadata']['discount_amount'] ?? 0;

        if ($promotionId) {
            try {
                $this->promotionUsageRepo->create(new PromotionUsageEntity(
                    null,
                    $promotionId,
                    null,
                    $appointmentId,
                    null,
                    $appointment->client_id,
                    null,
                    $discountAmount,
                    new \DateTime(),
                ));

                $this->promotionService->incrementUsedCount($promotionId);
            } catch (\Throwable $e) {
                throw new DomainException(self::ERR_ADD_PROMOTION_FAILED, 400);
            }
        } else {
            // Log::warning("Promotion ID $promotionId is not found. Skipping promotion usage insert.");
        }

        $this->appointmentRepo->update($appointmentId, [
            'payment_status' => 'paid',
            'payment_transaction_id' => $transactionId,
            'discount_amount' => $discountAmount,
            'status' => 'pending',
        ]);

        $now = now();
        $periodStart = $now->copy()->startOfMonth()->toDateString();
        $periodEnd = $now->copy()->endOfMonth()->toDateString();

        $providerInvoice = $this->providerInvoiceRepo->getByProviderAndPeriod(
            $appointment->provider_id,
            $periodStart,
            $periodEnd
        );

        if (!$providerInvoice) {
            $providerInvoice = $this->providerInvoiceRepo->create([
                'provider_id' => $appointment->provider_id,
                'invoice_number' => 'INV-' . now()->format('Ym') . '-' . str_pad($appointment->provider_id, 4, '0', STR_PAD_LEFT),
                'invoice_date' => now()->toDateString(),
                'due_date' => $appointment->appointment_date,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'total_appointments' => 0,
                'gross_revenue' => 0,
                'commission_amount' => 0,
                'net_amount' => 0,
                'status' => 'draft',
            ]);
        }

        $finalAmount = $appointment->total_amount - $discountAmount;
        $commissionRate = 5;
        $commissionAmount = $finalAmount * ($commissionRate / 100);

        $this->invoiceRepo->create([
            'invoice_id' => $providerInvoice->getId(),
            'appointment_id' => $appointment->id,
            'service_name' => $appointment->service['name'],
            'appointment_date' => $appointment->appointment_date,
            'amount' => $finalAmount,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
        ]);

        $this->providerInvoiceRepo->incrementFields(
            $providerInvoice->getId(),
            $finalAmount,
            $commissionAmount
        );
    }

    public function handlePaymentFailed(array $data): void
    {
        $appointmentId = $data['metadata']['appointment_id'] ?? null;
        if (!$appointmentId) return;

        $appointment = $this->appointmentRepo->find($appointmentId);
        if (!$appointment) return;

        $this->appointmentRepo->update($appointmentId, [
            'payment_status' => 'failed',
            'status' => 'pending',
        ]);
    }

    public function createPaymentIntent(array $data): array
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $appointment = $this->appointmentRepo->find($data['appointment_id']);
        if (!$appointment) {
            throw new DomainException(self::ERR_NOT_FOUND, 404);
        }

        $promotionId = $data['promotion_id'] ?? null;
        $discountAmount = $data['discount_amount'] ?? 0;

        $totalAmount = max(0, $appointment->total_amount - $discountAmount);

        $metadata = [
            'appointment_id' => $appointment->id,
        ];

        if (!empty($promotionId)) {
            $metadata['promotion_id'] = $promotionId;
        }

        if (!empty($discountAmount)) {
            $metadata['discount_amount'] = $discountAmount;
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Appointment Payment',
                    ],
                    'unit_amount' => (int) ($totalAmount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => config('services.stripe.success_url'),
            'cancel_url' => config('services.stripe.cancel_url'),
            'metadata' => $metadata,
        ]);

        return [
            'checkout_url' => $session->url,
            'session_id' => $session->id,
        ];
    }

    public function refund(string $paymentIntentId, ?int $amount = null): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::retrieve($paymentIntentId);
        $chargeId = $intent->latest_charge;

        if (!$chargeId) {
            throw new DomainException('Charge ID not found in PaymentIntent.');
        }

        $charge = Charge::retrieve($chargeId);
        if ($charge->refunded || $charge->amount_refunded >= $charge->amount) {
            throw new DomainException("Charge has already been refunded or fully refunded.");
        }

        $params = ['charge' => $chargeId];
        if ($amount !== null) {
            $params['amount'] = $amount;
        }

        Refund::create($params);
    }
}
