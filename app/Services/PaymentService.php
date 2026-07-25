<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentService
{
    public function processPayment(Order $order, string $method, array $paymentData = []): array
    {
        return match ($method) {
            'stripe' => $this->processStripePayment($order, $paymentData),
            'paypal' => $this->processPayPalPayment($order, $paymentData),
            'bank_transfer' => $this->processBankTransfer($order),
            'cod' => $this->processCashOnDelivery($order),
            default => throw new \InvalidArgumentException("Unsupported payment method: {$method}"),
        };
    }

    protected function processStripePayment(Order $order, array $data): array
    {
        // Stripe integration would go here using laravel/cashier
        // \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
        // $charge = \Stripe\Charge::create([...]);

        $transactionId = 'stripe_' . Str::random(24);

        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => 'stripe',
            'status' => 'completed',
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'currency' => $order->currency,
            'metadata' => $data,
            'paid_at' => now(),
        ]);

        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'payment' => $payment,
        ];
    }

    protected function processPayPalPayment(Order $order, array $data): array
    {
        // PayPal integration would go here using PayPal SDK
        $transactionId = $data['transaction_id'] ?? ('paypal_' . Str::random(24));

        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => 'paypal',
            'status' => 'completed',
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'currency' => $order->currency,
            'metadata' => $data,
            'paid_at' => now(),
        ]);

        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'payment' => $payment,
        ];
    }

    protected function processBankTransfer(Order $order): array
    {
        Payment::create([
            'order_id' => $order->id,
            'method' => 'bank_transfer',
            'status' => 'pending',
            'amount' => $order->total,
            'currency' => $order->currency,
            'notes' => 'Awaiting bank transfer confirmation',
        ]);

        return [
            'success' => true,
            'message' => 'Order placed. Please complete bank transfer to confirm your order.',
            'payment_instructions' => [
                'bank' => config('ecommerce.bank_details.name', 'Example Bank'),
                'account_name' => config('ecommerce.bank_details.account_name', 'Flower Shop Inc.'),
                'account_number' => config('ecommerce.bank_details.account_number', '1234567890'),
                'routing_number' => config('ecommerce.bank_details.routing_number', '987654321'),
                'amount' => $order->total,
                'reference' => $order->order_number,
            ],
        ];
    }

    protected function processCashOnDelivery(Order $order): array
    {
        Payment::create([
            'order_id' => $order->id,
            'method' => 'cod',
            'status' => 'pending',
            'amount' => $order->total,
            'currency' => $order->currency,
            'notes' => 'Cash on delivery',
        ]);

        return [
            'success' => true,
            'message' => 'Order placed. Pay upon delivery.',
        ];
    }

    public function refundPayment(Payment $payment, float $amount = null): array
    {
        $amount = $amount ?? $payment->amount;

        // Process refund via payment gateway
        // Stripe: \Stripe\Refund::create(['payment_intent' => $payment->transaction_id]);

        $payment->update([
            'status' => 'refunded',
            'metadata' => array_merge($payment->metadata ?? [], [
                'refunded_at' => now()->toIso8601String(),
                'refund_amount' => $amount,
            ]),
        ]);

        $payment->order->update([
            'status' => 'refunded',
            'payment_status' => 'refunded',
        ]);

        return [
            'success' => true,
            'message' => "Payment of \${$amount} refunded successfully.",
        ];
    }
}
