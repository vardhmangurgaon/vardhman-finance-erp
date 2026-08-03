<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Loan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayService
{
    protected Api $api;

    public function __construct(
        protected SmartCollectionService $collectionService,
    ) {
        $this->api = new Api(config('razorpay.key_id'), config('razorpay.key_secret'));
    }

    public function createOrder(Loan $loan, float $amount): array
    {
        $amountInPaise = (int) round($amount * 100);

        if ($amountInPaise < 100) {
            throw new \InvalidArgumentException('The payment amount must be at least ₹1.00.');
        }

        $outstandingInPaise = (int) round($loan->outstandingAmount() * 100);
        if ($outstandingInPaise < $amountInPaise) {
            throw new \InvalidArgumentException('The payment amount exceeds the outstanding loan balance.');
        }

        $order = $this->api->order->create([
            'receipt' => sprintf('loan_%d_%s', $loan->id, now()->format('YmdHisv')),
            'amount' => $amountInPaise,
            'currency' => config('razorpay.currency', 'INR'),
            'payment_capture' => 1,
            'notes' => [
                'loan_id' => (string) $loan->id,
                'loan_no' => $loan->loan_no,
            ],
        ]);

        $orderId = $order['id'];
        Cache::put($this->orderCacheKey($orderId), [
            'loan_id' => $loan->id,
            'amount_in_paise' => $amountInPaise,
        ], now()->addHours(2));

        return [
            'key' => config('razorpay.key_id'),
            'order_id' => $orderId,
            'amount' => $amountInPaise / 100,
            'currency' => config('razorpay.currency', 'INR'),
            'loan_id' => $loan->id,
            'loan_no' => $loan->loan_no,
            'customer_name' => optional($loan->customer)->customer_name,
            'mobile' => optional($loan->customer)->mobile,
            'email' => optional($loan->customer)->email,
            'company' => config('razorpay.company_name'),
        ];
    }

    public function checkoutData(Loan $loan, float $amount): array
    {
        $order = $this->createOrder($loan, $amount);

        return [
            'key' => $order['key'],
            'order_id' => $order['order_id'],
            'amount' => (int) round($order['amount'] * 100),
            'currency' => $order['currency'],
            'name' => config('razorpay.company_name'),
            'description' => "EMI payment for {$loan->loan_no}",
            'prefill' => [
                'name' => optional($loan->customer)->customer_name,
                'contact' => optional($loan->customer)->mobile,
                'email' => optional($loan->customer)->email,
            ],
            'theme' => ['color' => '#0B4EA2'],
        ];
    }

    /**
     * Verifies the browser callback against the server-created order and the
     * payment held by Razorpay. Browser-supplied amount and loan ID are never
     * trusted as the source of truth.
     */
    public function verifyCallback(array $data): ?array
    {
        foreach (['loan_id', 'amount', 'razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature'] as $field) {
            if (empty($data[$field])) {
                return null;
            }
        }

        $expected = Cache::get($this->orderCacheKey($data['razorpay_order_id']));
        if (! is_array($expected)
            || (int) $expected['loan_id'] !== (int) $data['loan_id']
            || (int) $expected['amount_in_paise'] !== (int) round(((float) $data['amount']) * 100)) {
            Log::warning('Razorpay callback did not match a server-created order.', [
                'order_id' => $data['razorpay_order_id'],
                'payment_id' => $data['razorpay_payment_id'],
            ]);
            return null;
        }

        try {
            $this->api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature' => $data['razorpay_signature'],
            ]);

            $payment = $this->api->payment->fetch($data['razorpay_payment_id'])->toArray();
        } catch (SignatureVerificationError $exception) {
            Log::warning('Razorpay payment signature verification failed.', ['payment_id' => $data['razorpay_payment_id']]);
            return null;
        } catch (\Throwable $exception) {
            Log::error('Unable to verify Razorpay payment.', ['payment_id' => $data['razorpay_payment_id'], 'message' => $exception->getMessage()]);
            return null;
        }

        if (($payment['order_id'] ?? null) !== $data['razorpay_order_id']
            || (int) ($payment['amount'] ?? 0) !== (int) $expected['amount_in_paise']
            || ($payment['currency'] ?? null) !== config('razorpay.currency', 'INR')
            || ($payment['status'] ?? null) !== 'captured') {
            Log::warning('Razorpay payment did not reach captured status or did not match its order.', [
                'order_id' => $data['razorpay_order_id'],
                'payment_id' => $data['razorpay_payment_id'],
                'status' => $payment['status'] ?? null,
            ]);
            return null;
        }

        return [
            'loan_id' => (int) $expected['loan_id'],
            'amount' => $expected['amount_in_paise'] / 100,
            'razorpay_order_id' => $data['razorpay_order_id'],
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature' => $data['razorpay_signature'],
            'gateway' => $payment,
        ];
    }

    public function verifyWebhook(string $payload, ?string $signature): bool
    {
        $secret = config('razorpay.webhook_secret');

        if (blank($secret) || blank($signature)) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }

    public function processSuccessfulPayment(Loan $loan, array $paymentData, float $amount): Collection
    {
        return DB::transaction(function () use ($loan, $paymentData, $amount) {
            $existing = Collection::where('razorpay_payment_id', $paymentData['razorpay_payment_id'])->first();
            if ($existing) {
                return $existing;
            }

            $collection = $this->collectionService->saveCollection([
                'loan_id' => $loan->id,
                'collection_date' => now()->toDateString(),
                'amount' => $amount,
                'payment_mode' => 'Razorpay',
                'transaction_no' => $paymentData['razorpay_payment_id'],
                'remarks' => 'Online payment via Razorpay',
                'razorpay_order_id' => $paymentData['razorpay_order_id'],
                'razorpay_payment_id' => $paymentData['razorpay_payment_id'],
                'razorpay_signature' => $paymentData['razorpay_signature'] ?? null,
                'payment_status' => 'Success',
                'gateway_response' => $paymentData['gateway'] ?? null,
            ]);

            $collection->update([
                'razorpay_order_id' => $paymentData['razorpay_order_id'],
                'razorpay_payment_id' => $paymentData['razorpay_payment_id'],
                'razorpay_signature' => $paymentData['razorpay_signature'] ?? null,
                'payment_status' => 'Success',
                'gateway_response' => $paymentData['gateway'] ?? null,
            ]);

            Cache::forget($this->orderCacheKey($paymentData['razorpay_order_id']));

            return $collection;
        });
    }

    public function handleWebhook(array $payload): bool
    {
        if (($payload['event'] ?? null) !== 'payment.captured') {
            return true;
        }

        $payment = data_get($payload, 'payload.payment.entity');
        $loanId = data_get($payment, 'notes.loan_id');

        if (! is_array($payment) || ! $loanId || ($payment['status'] ?? null) !== 'captured') {
            return false;
        }

        $loan = Loan::find($loanId);
        if (! $loan) {
            Log::warning('Razorpay webhook referenced an unknown loan.', ['loan_id' => $loanId, 'payment_id' => $payment['id'] ?? null]);
            return false;
        }

        return (bool) $this->processSuccessfulPayment($loan, [
            'razorpay_order_id' => $payment['order_id'],
            'razorpay_payment_id' => $payment['id'],
            'gateway' => $payment,
        ], ((int) $payment['amount']) / 100);
    }

    public function createPaymentLink(Loan $loan, float $amount): array
    {
        $payment = $this->api->paymentLink->create([
            'amount' => (int) round($amount * 100),
            'currency' => config('razorpay.currency', 'INR'),
            'accept_partial' => true,
            'description' => "Loan EMI: {$loan->loan_no}",
            'customer' => [
                'name' => optional($loan->customer)->customer_name,
                'contact' => optional($loan->customer)->mobile,
                'email' => optional($loan->customer)->email,
            ],
            'notify' => ['sms' => true, 'email' => false],
            'reminder_enable' => true,
            'notes' => ['loan_id' => (string) $loan->id, 'loan_no' => $loan->loan_no],
        ]);

        return ['id' => $payment['id'], 'short_url' => $payment['short_url'], 'status' => $payment['status']];
    }

    public function refund(string $paymentId, ?float $amount = null): array
    {
        $payment = $this->api->payment->fetch($paymentId);
        $data = $amount === null ? [] : ['amount' => (int) round($amount * 100)];
        return $payment->refund($data)->toArray();
    }

    public function collectionByPaymentId(string $paymentId): ?Collection
    {
        return Collection::where('razorpay_payment_id', $paymentId)->first();
    }

    public function paymentStatus(string $paymentId): ?string
    {
        return $this->collectionByPaymentId($paymentId)?->payment_status;
    }

    public function receiptData(Collection $collection): array
    {
        $collection->load(['loan.customer', 'allocations.emiSchedule']);

        return [
            'receipt_no' => $collection->receipt_no,
            'date' => optional($collection->collection_date)->format('d-m-Y'),
            'customer' => optional($collection->loan->customer)->customer_name,
            'loan_no' => optional($collection->loan)->loan_no,
            'amount' => $collection->amount,
            'payment_mode' => $collection->payment_mode,
            'transaction_no' => $collection->transaction_no,
            'payment_status' => $collection->payment_status,
            'allocations' => $collection->allocations,
        ];
    }

    public function ping(): bool
    {
        try {
            $this->api->order->all(['count' => 1]);
            return true;
        } catch (\Throwable $exception) {
            Log::error('Razorpay connectivity check failed.', ['message' => $exception->getMessage()]);
            return false;
        }
    }

    protected function orderCacheKey(string $orderId): string
    {
        return "razorpay:order:{$orderId}";
    }
}
